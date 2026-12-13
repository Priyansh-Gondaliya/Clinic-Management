<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Payment;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class VisitController extends Controller
{
    /**
     * Display a listing of the visits.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $query = Visit::with(['patient', 'payment'])->latest('visit_date');

        // Apply date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('visit_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('visit_date', '<=', $request->date_to);
        }

        // Apply treatment type filter
        if ($request->filled('treatment_type')) {
            switch ($request->treatment_type) {
                case 'homeopathy':
                    $query->where('is_homeopathy', true);
                    break;
                case 'phlebotomy':
                    $query->where('is_phlebotomy', true);
                    break;
                case 'bottle':
                    $query->where('is_injected_bottle', true);
                    break;
            }
        }

        // Apply patient search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('contact', 'like', "%{$search}%");
            });
        }

        $key = 'visits:index:'.Cache::get('data:version', 1).':'.md5(serialize($request->query()));
        $visits = Cache::remember($key, 300, fn () => $query->paginate(15));

        return view('visits.index', compact('visits'));
    }

    /**
     * Show the form for creating a new visit.
     *
     * @return Response
     */
    public function create(Request $request)
    {
        if ($request->has('patient_id')) {
            $patient = Patient::findOrFail($request->patient_id);

            return view('visits.create', compact('patient'));
        }

        $patients = Patient::orderBy('name')->get();

        return view('visits.create', compact('patients'));
    }

    /**
     * Store a newly created visit in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'visit_date' => 'required|date',
            'illness_description' => 'required|string',
            'is_homeopathy' => 'nullable',
            'is_phlebotomy' => 'nullable',
            'is_injected_bottle' => 'nullable',
            'bottle_duration_days' => 'nullable|integer|min:1',
            'total_charge' => 'required|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0|lte:total_charge',
            'payment_method' => 'required|in:cash,upi,card,other',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Use transaction with a return value
            $result = DB::transaction(function () use ($request) {
                // Create visit record
                $visit = Visit::create([
                    'patient_id' => $request->patient_id,
                    'visit_date' => $request->visit_date,
                    'illness_description' => $request->illness_description,
                    'is_homeopathy' => $request->has('is_homeopathy') ? 1 : 0,
                    'is_phlebotomy' => $request->has('is_phlebotomy') ? 1 : 0,
                    'is_injected_bottle' => $request->has('is_injected_bottle') ? 1 : 0,
                    'bottle_duration_days' => $request->has('is_injected_bottle') ? $request->bottle_duration_days : null,
                ]);

                // Create payment record
                $payment = Payment::create([
                    'visit_id' => $visit->id,
                    'total_charge' => $request->total_charge,
                    'amount_paid' => $request->amount_paid,
                    'payment_method' => $request->payment_method,
                    'is_paid' => $request->amount_paid >= $request->total_charge,
                ]);

                return true; // Return success indicator
            });

            if ($result) {
                return redirect()->route('visits.index')
                    ->with('success', 'Visit record created successfully.');
            } else {
                throw new \Exception('Transaction failed');
            }

        } catch (\Exception $e) {
            // Message only: exception/request data can contain patient details.
            \Log::error('Failed to create visit record: '.$e->getMessage());

            return back()
                ->with('error', 'Failed to create visit record. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display the specified visit.
     */
    public function show(Visit $visit): View
    {
        $visit->load(['patient', 'payment', 'treatments.medicine']);

        return view('visits.show', compact('visit'));
    }

    /**
     * Show the form for editing the specified visit.
     */
    public function edit(Visit $visit): View
    {
        $visit->load(['patient', 'payment']);

        return view('visits.edit', compact('visit'));
    }

    /**
     * Update the specified visit in storage.
     */
    public function update(Request $request, Visit $visit): RedirectResponse
    {
        $validated = $request->validate([
            'visit_date' => 'required|date',
            'illness_description' => 'required|string',
            'is_homeopathy' => 'nullable',
            'is_phlebotomy' => 'nullable',
            'is_injected_bottle' => 'nullable',
            'bottle_duration_days' => 'nullable|integer|min:1',
            'total_charge' => 'required|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0|lte:total_charge',
            'payment_method' => 'required|in:cash,upi,card,other',
        ]);

        try {
            DB::transaction(function () use ($request, $validated, $visit) {
                $visit->update([
                    'visit_date' => $validated['visit_date'],
                    'illness_description' => $validated['illness_description'],
                    'is_homeopathy' => $request->has('is_homeopathy'),
                    'is_phlebotomy' => $request->has('is_phlebotomy'),
                    'is_injected_bottle' => $request->has('is_injected_bottle'),
                    'bottle_duration_days' => $request->has('is_injected_bottle')
                        ? $validated['bottle_duration_days']
                        : null,
                ]);

                $payment = $visit->payment()->updateOrCreate([], [
                    'total_charge' => $validated['total_charge'],
                    'amount_paid' => $validated['amount_paid'],
                    'payment_method' => $validated['payment_method'],
                ]);

                $visit->patient()->update(['is_paid' => $payment->isComplete()]);
            });

            return redirect()->route('visits.show', $visit)
                ->with('success', 'Visit updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update visit. Please try again.')->withInput();
        }
    }

    /**
     * Remove the specified visit from storage.
     */
    public function destroy(Visit $visit): RedirectResponse
    {
        $visit->delete();

        return redirect()->route('visits.index')
            ->with('success', 'Visit deleted successfully.');
    }
}
