<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Visit;
use App\Models\Medicine;
use App\Models\Payment;
use App\Models\Treatment;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display pending payments report.
     */
    public function pending(): View
    {
        $pendingPayments = Payment::with(['visit.patient'])
            ->where('is_paid', false)
            ->latest()
            ->get()
            ->groupBy('visit.patient.id')
            ->map(function ($payments) {
                return [
                    'patient' => $payments->first()->visit->patient,
                    'total_pending' => $payments->sum(function ($payment) {
                        return $payment->total_charge - $payment->amount_paid;
                    }),
                    'visits' => $payments->count(),
                    'last_visit' => $payments->first()->visit->visit_date
                ];
            });

        return view('reports.pending', compact('pendingPayments'));
    }

    /**
     * Display clinic overview report.
     */
    public function overview(Request $request): View
    {
        // Date range for report
        $fromDate = $request->input('from_date', now()->startOfMonth());
        $toDate = $request->input('to_date', now());

        // Patient statistics
        $patientStats = [
            'total' => Patient::count(),
            'new' => Patient::whereBetween('created_at', [$fromDate, $toDate])->count(),
            'regular' => Patient::where('is_regular', true)->count()
        ];

        // Visit statistics
        $visitStats = [
            'total' => Visit::whereBetween('visit_date', [$fromDate, $toDate])->count(),
            'homeopathy' => Visit::where('is_homeopathy', true)
                ->whereBetween('visit_date', [$fromDate, $toDate])
                ->count(),
            'phlebotomy' => Visit::where('is_phlebotomy', true)
                ->whereBetween('visit_date', [$fromDate, $toDate])
                ->count(),
            'bottle' => Visit::where('is_injected_bottle', true)
                ->whereBetween('visit_date', [$fromDate, $toDate])
                ->count()
        ];

        // Medicine statistics
        $medicineStats = [
            'total_medicines' => Medicine::count(),
            'low_stock' => Medicine::where('stock_quantity', '<', 5)->count(),
            'expired' => Medicine::whereDate('expiry_date', '<', now())->count(),
            'most_used' => Treatment::select('medicine_id', DB::raw('SUM(quantity_given) as total_used'))
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->groupBy('medicine_id')
                ->with('medicine')
                ->orderByDesc('total_used')
                ->limit(5)
                ->get()
        ];

        // Payment statistics
        $paymentStats = [
            'total_revenue' => Payment::whereBetween('created_at', [$fromDate, $toDate])
                ->sum('amount_paid'),
            'pending_amount' => Payment::where('is_paid', false)
                ->sum(DB::raw('total_charge - amount_paid')),
            'payment_methods' => Payment::whereBetween('created_at', [$fromDate, $toDate])
                ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount_paid) as total'))
                ->groupBy('payment_method')
                ->get()
        ];

        // Daily visit trend
        $visitTrend = Visit::select(
            DB::raw('DATE(visit_date) as date'),
            DB::raw('COUNT(*) as total')
        )
            ->whereBetween('visit_date', [$fromDate, $toDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Treatment type distribution
        $treatmentDistribution = Treatment::select(
            'type_of_treatment',
            DB::raw('COUNT(*) as total')
        )
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->groupBy('type_of_treatment')
            ->get();

        return view('reports.overview', compact(
            'fromDate',
            'toDate',
            'patientStats',
            'visitStats',
            'medicineStats',
            'paymentStats',
            'visitTrend',
            'treatmentDistribution'
        ));
    }

    /**
     * Generate medicine inventory report.
     */
    public function inventory(): View
    {
        $medicines = Medicine::withCount(['treatments as usage_count' => function ($query) {
            $query->whereMonth('created_at', now()->month);
        }])
            ->orderBy('stock_quantity')
            ->get()
            ->map(function ($medicine) {
                return [
                    'medicine' => $medicine,
                    'status' => $medicine->isLowStock() ? 'low' : ($medicine->isExpired() ? 'expired' : 'ok'),
                    'monthly_usage' => $medicine->usage_count
                ];
            });

        return view('reports.inventory', compact('medicines'));
    }
}