<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Visit;
use App\Models\Medicine;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with clinic statistics.
     */
    public function index(): View
    {
        // Get today's statistics
        $todayStats = [
            'visits' => Visit::whereDate('visit_date', today())->count(),
            'new_patients' => Patient::whereDate('created_at', today())->count(),
            'income' => Payment::whereDate('created_at', today())->sum('amount_paid'),
            'pending_payments' => Payment::where('is_paid', false)->count()
        ];

        // Get medicine alerts
        $medicineAlerts = [
            'low_stock' => Medicine::where('stock_quantity', '<', 5)->count(),
            'expired' => Medicine::whereDate('expiry_date', '<', now())->count()
        ];

        // Get monthly visit statistics for chart
        if (DB::getDriverName() === 'pgsql') {
            $monthlyVisits = Visit::select(
                DB::raw("to_char(visit_date, 'YYYY-MM') as month"),
                DB::raw('COUNT(*) as total')
            )
                ->groupBy('month')
                ->orderBy('month')
                ->limit(6)
                ->get();
        } else {
            $monthlyVisits = Visit::select(
                DB::raw('DATE_FORMAT(visit_date, "%Y-%m") as month'),
                DB::raw('COUNT(*) as total')
            )
                ->groupBy('month')
                ->orderBy('month')
                ->limit(6)
                ->get();
        }

        // Get medicine usage statistics for chart
        $medicineUsage = DB::table('treatments')
            ->join('medicines', 'treatments.medicine_id', '=', 'medicines.id')
            ->select('medicines.name', DB::raw('SUM(treatments.quantity_given) as total_used'))
            ->groupBy('medicines.id', 'medicines.name')
            ->orderByDesc('total_used')
            ->limit(5)
            ->get();

        // Get recent activities
        $recentVisits = Visit::with(['patient', 'payment'])
            ->latest()
            ->limit(5)
            ->get();

        $recentPayments = Payment::with('visit.patient')
            ->latest()
            ->limit(5)
            ->get();

        // Get payment statistics
        $paymentStats = [
            'total_revenue' => Payment::sum('amount_paid'),
            'pending_amount' => Payment::where('is_paid', false)
                ->sum(DB::raw('total_charge - amount_paid')),
            'monthly_revenue' => Payment::whereMonth('created_at', now()->month)
                ->sum('amount_paid')
        ];

        // Get treatment statistics
        $treatmentStats = [
            'homeopathy' => Visit::where('is_homeopathy', true)
                ->whereMonth('visit_date', now()->month)
                ->count(),
            'phlebotomy' => Visit::where('is_phlebotomy', true)
                ->whereMonth('visit_date', now()->month)
                ->count(),
            'bottle' => Visit::where('is_injected_bottle', true)
                ->whereMonth('visit_date', now()->month)
                ->count()
        ];

        return view('dashboard', compact(
            'todayStats',
            'medicineAlerts',
            'monthlyVisits',
            'medicineUsage',
            'recentVisits',
            'recentPayments',
            'paymentStats',
            'treatmentStats'
        ));
    }
}