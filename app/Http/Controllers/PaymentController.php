<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments.
     */
    public function index(Request $request): View
    {
        $query = Payment::with(['visit.patient']);

        // Filter by payment status
        if ($request->has('status')) {
            $query->where('is_paid', $request->boolean('status'));
        }

        // Filter by payment method
        if ($method = $request->input('method')) {
            $query->where('payment_method', $method);
        }

        // Filter by date range
        if ($from = $request->input('from_date')) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->input('to_date')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $key = 'payments:index:' . Cache::get('data:version', 1) . ':' . md5(serialize($request->query()));
        $data = Cache::remember($key, 300, function () use ($query) {
            $payments = $query->latest()->paginate(15);

            $stats = [
                'total_pending' => Payment::where('is_paid', false)->sum('total_charge'),
                'total_received' => Payment::sum('amount_paid'),
                'today_received' => Payment::whereDate('created_at', today())->sum('amount_paid')
            ];

            return compact('payments', 'stats');
        });

        return view('payments.index', $data);
    }

    /**
     * Show the form for creating a new payment.
     */
    public function create(Request $request): View
    {
        $visit = Visit::with(['patient', 'payment'])->findOrFail($request->input('visit_id'));
        return view('payments.create', compact('visit'));
    }

    /**
     * Store a newly created payment.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'visit_id' => 'required|exists:visits,id',
            'total_charge' => 'required|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0|lte:total_charge',
            'payment_method' => 'required|in:cash,upi,card,other'
        ]);

        try {
            DB::transaction(function() use ($validated) {
                // Use updateOrCreate for single-payment-per-visit model
                $payment = Payment::updateOrCreate(
                    ['visit_id' => $validated['visit_id']],
                    $validated
                );

                // Update patient payment status if payment is complete
                if ($payment->isComplete()) {
                    $payment->visit->patient()->update(['is_paid' => true]);
                }
            });

            return redirect()->route('payments.index')
                ->with('success', 'Payment recorded successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to record payment.');
        }
    }

    /**
     * Display the specified payment.
     */
    public function show(Payment $payment): View
    {
        $payment->load(['visit.patient']);
        return view('payments.show', compact('payment'));
    }

    /**
     * Show the form for editing the specified payment.
     */
    public function edit(Payment $payment): View
    {
        $payment->load(['visit.patient']);
        return view('payments.edit', compact('payment'));
    }

    /**
     * Update the specified payment.
     */
    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'amount_paid' => 'required|numeric|min:0.01|max:' . $payment->getRemainingBalance(),
            'payment_method' => 'required|in:cash,upi,card,other'
        ]);

        try {
            DB::transaction(function() use ($payment, $validated) {
                // Update payment
                $payment->amount_paid += $validated['amount_paid'];
                $payment->payment_method = $validated['payment_method'];
                $payment->save();

                // Update patient payment status if payment is complete
                if ($payment->isComplete()) {
                    $payment->visit->patient()->update(['is_paid' => true]);
                }
            });

            return redirect()->route('payments.show', $payment)
                ->with('success', 'Payment updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update payment.');
        }
    }

    /**
     * Get pending payments report.
     */
    public function pendingPayments(): View
    {
        $key = 'payments:pending:' . Cache::get('data:version', 1);

        $pendingPayments = Cache::remember($key, 300, function () {
            return Payment::with(['visit.patient'])
                ->where('is_paid', false)
                ->latest()
                ->get()
                ->groupBy(function ($payment) {
                    return $payment->visit->patient_id;
                })
                ->map(function ($group) {
                    $first = $group->first();

                    return [
                        'patient' => $first->visit->patient,
                        'total_pending' => $group->sum(function ($payment) {
                            return $payment->total_charge - $payment->amount_paid;
                        }),
                        'visits' => $group->count(),
                        'last_visit' => $first->visit->visit_date,
                    ];
                });
        });

        return view('payments.pending', compact('pendingPayments'));
    }
}