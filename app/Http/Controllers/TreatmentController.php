<?php

namespace App\Http\Controllers;

use App\Models\Treatment;
use App\Models\Visit;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TreatmentController extends Controller
{
    /**
     * Display a listing of treatments.
     */
    public function index(Request $request): View
    {
        $query = Treatment::with(['visit.patient', 'medicine']);

        // Filter by treatment type
        if ($type = $request->input('type')) {
            $query->where('type_of_treatment', $type);
        }

        // Filter by date range
        if ($from = $request->input('from_date')) {
            $query->whereHas('visit', function($q) use ($from) {
                $q->whereDate('visit_date', '>=', $from);
            });
        }

        if ($to = $request->input('to_date')) {
            $query->whereHas('visit', function($q) use ($to) {
                $q->whereDate('visit_date', '<=', $to);
            });
        }

        $key = 'treatments:index:' . Cache::get('data:version', 1) . ':' . md5(serialize($request->query()));
        $treatments = Cache::remember($key, 300, fn () => $query->latest()->paginate(15));

        return view('treatments.index', compact('treatments'));
    }

    /**
     * Show the form for creating a new treatment.
     */
    public function create(Request $request): View
    {
        $visit = null;
        if ($visitId = $request->input('visit_id')) {
            $visit = Visit::with('patient')->findOrFail($visitId);
        }
        $visits = Visit::with('patient')
            ->whereDate('visit_date', '>=', now()->subDays(30))
            ->orderBy('visit_date', 'desc')
            ->get();
        $medicines = Medicine::where('stock_quantity', '>', 0)
            ->whereDate('expiry_date', '>', now())
            ->get();

        return view('treatments.create', compact('visit', 'visits', 'medicines'));
    }

    /**
     * Store a newly created treatment.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'visit_id' => 'required|exists:visits,id',
            'medicine_id' => 'required|exists:medicines,id',
            'quantity_given' => 'required|integer|min:1',
            'dosage' => 'required|string',
            'duration_days' => 'required|integer|min:1',
            'type_of_treatment' => 'required|in:checkup,dressing,injection,prescription,other',
            'treatment_notes' => 'nullable|string'
        ]);

        try {
            DB::transaction(function() use ($validated) {
                // Check medicine stock
                $medicine = Medicine::findOrFail($validated['medicine_id']);
                if ($medicine->stock_quantity < $validated['quantity_given']) {
                    throw new \Exception('Insufficient medicine stock.');
                }

                // Create treatment (stock will be automatically reduced via model event)
                Treatment::create($validated);
            });

            return redirect()->route('visits.show', $validated['visit_id'])
                ->with('success', 'Treatment added successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified treatment.
     */
    public function show(Treatment $treatment): View
    {
        $treatment->load(['visit.patient', 'medicine']);
        return view('treatments.show', compact('treatment'));
    }

    /**
     * Show the form for editing the specified treatment.
     */
    public function edit(Treatment $treatment): View
    {
        $treatment->load(['visit.patient', 'medicine']);
        $medicines = Medicine::where('stock_quantity', '>', 0)
            ->whereDate('expiry_date', '>', now())
            ->get();

        return view('treatments.edit', compact('treatment', 'medicines'));
    }

    /**
     * Update the specified treatment.
     */
    public function update(Request $request, Treatment $treatment): RedirectResponse
    {
        $validated = $request->validate([
            'dosage' => 'required|string',
            'duration_days' => 'required|integer|min:1',
            'type_of_treatment' => 'required|in:checkup,dressing,injection,prescription,other',
            'treatment_notes' => 'nullable|string'
        ]);

        $treatment->update($validated);

        return redirect()->route('treatments.show', $treatment)
            ->with('success', 'Treatment updated successfully.');
    }

    /**
     * Remove the specified treatment.
     */
    public function destroy(Treatment $treatment): RedirectResponse
    {
        // Prevent deletion of old treatments
        if ($treatment->created_at->diffInDays() > 7) {
            return back()->with('error', 'Cannot delete treatments older than 7 days.');
        }

        $treatment->delete();

        return redirect()->route('visits.show', $treatment->visit_id)
            ->with('success', 'Treatment deleted successfully.');
    }
}