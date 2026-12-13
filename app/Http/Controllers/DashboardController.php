<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with clinic statistics.
     */
    public function index(): View
    {
        // shortcut: aggregates can be up to 5 min stale; writes bump data:version, so UI entries appear immediately. Upgrade: forget this key if a write path bypasses model events.
        $data = Cache::remember('dashboard:index:' . Cache::get('data:version', 1), 300, function () {
            $today = today()->toDateString();
            $tomorrow = today()->addDay()->toDateString();
            $monthStart = now()->startOfMonth()->toDateString();
            $monthEnd = now()->addMonthNoOverflow()->startOfMonth()->toDateString();

            // One query for payment totals instead of five.
            $paymentAgg = DB::table('payments')->selectRaw(
                'COALESCE(SUM(amount_paid), 0) as total_revenue,
                 COALESCE(SUM(CASE WHEN is_paid = false THEN total_charge - amount_paid ELSE 0 END), 0) as pending_amount,
                 COALESCE(SUM(CASE WHEN is_paid = false THEN 1 ELSE 0 END), 0) as pending_count,
                 COALESCE(SUM(CASE WHEN created_at >= ? AND created_at < ? THEN amount_paid ELSE 0 END), 0) as income_today,
                 COALESCE(SUM(CASE WHEN created_at >= ? THEN amount_paid ELSE 0 END), 0) as monthly_revenue',
                [$today, $tomorrow, $monthStart]
            )->first();

            // One query for today's visits plus this month's treatment types.
            $visitAgg = DB::table('visits')->selectRaw(
                'COALESCE(SUM(CASE WHEN visit_date >= ? AND visit_date < ? THEN 1 ELSE 0 END), 0) as visits_today,
                 COALESCE(SUM(CASE WHEN visit_date >= ? AND visit_date < ? AND is_homeopathy = true THEN 1 ELSE 0 END), 0) as homeopathy,
                 COALESCE(SUM(CASE WHEN visit_date >= ? AND visit_date < ? AND is_phlebotomy = true THEN 1 ELSE 0 END), 0) as phlebotomy,
                 COALESCE(SUM(CASE WHEN visit_date >= ? AND visit_date < ? AND is_injected_bottle = true THEN 1 ELSE 0 END), 0) as bottle',
                [$today, $tomorrow, $monthStart, $monthEnd, $monthStart, $monthEnd, $monthStart, $monthEnd]
            )->first();

            $patientAgg = DB::table('patients')->selectRaw(
                'COUNT(*) as total,
                 COALESCE(SUM(CASE WHEN created_at >= ? AND created_at < ? THEN 1 ELSE 0 END), 0) as new_today,
                 COALESCE(SUM(CASE WHEN is_regular = true THEN 1 ELSE 0 END), 0) as regular',
                [$today, $tomorrow]
            )->first();

            $medicineAgg = DB::table('medicines')->selectRaw(
                'COUNT(*) as total,
                 COALESCE(SUM(CASE WHEN stock_quantity < 5 THEN 1 ELSE 0 END), 0) as low_stock,
                 COALESCE(SUM(CASE WHEN expiry_date < ? THEN 1 ELSE 0 END), 0) as expired',
                [$today]
            )->first();

            $todayStats = [
                'visits' => (int) $visitAgg->visits_today,
                'new_patients' => (int) $patientAgg->new_today,
                'income' => (float) $paymentAgg->income_today,
                'pending_payments' => (int) $paymentAgg->pending_count,
            ];

            $medicineAlerts = [
                'low_stock' => (int) $medicineAgg->low_stock,
                'expired' => (int) $medicineAgg->expired,
            ];

            // Monthly visit statistics for chart
            if (DB::getDriverName() === 'pgsql') {
                $monthlyVisits = Visit::select(
                    DB::raw("to_char(visit_date, 'YYYY-MM') as month"),
                    DB::raw('COUNT(*) as total')
                )
                    ->groupBy('month')
                    ->orderBy('month')
                    ->limit(6)
                    ->get();
            } elseif (DB::getDriverName() === 'sqlite') {
                $monthlyVisits = Visit::select(
                    DB::raw("strftime('%Y-%m', visit_date) as month"),
                    DB::raw('COUNT(*) as total')
                )
                    ->groupBy('month')
                    ->orderBy('month')
                    ->limit(6)
                    ->get();
            } else {
                $monthlyVisits = Visit::select(
                    DB::raw("DATE_FORMAT(visit_date, '%Y-%m') as month"),
                    DB::raw('COUNT(*) as total')
                )
                    ->groupBy('month')
                    ->orderBy('month')
                    ->limit(6)
                    ->get();
            }

            // Medicine usage statistics for chart
            $medicineUsage = DB::table('treatments')
                ->join('medicines', 'treatments.medicine_id', '=', 'medicines.id')
                ->select('medicines.name', DB::raw('SUM(treatments.quantity_given) as total_used'))
                ->groupBy('medicines.id', 'medicines.name')
                ->orderByDesc('total_used')
                ->limit(5)
                ->get();

            // Recent activities
            $recentVisits = Visit::with(['patient', 'payment'])
                ->latest()
                ->limit(5)
                ->get();

            $recentPayments = Payment::with('visit.patient')
                ->latest()
                ->limit(5)
                ->get();

            $paymentStats = [
                'total_revenue' => (float) $paymentAgg->total_revenue,
                'pending_amount' => (float) $paymentAgg->pending_amount,
                'monthly_revenue' => (float) $paymentAgg->monthly_revenue,
            ];

            $treatmentStats = [
                'homeopathy' => (int) $visitAgg->homeopathy,
                'phlebotomy' => (int) $visitAgg->phlebotomy,
                'bottle' => (int) $visitAgg->bottle,
            ];

            return compact(
                'todayStats',
                'medicineAlerts',
                'monthlyVisits',
                'medicineUsage',
                'recentVisits',
                'recentPayments',
                'paymentStats',
                'treatmentStats'
            );
        });

        return view('dashboard', $data);
    }
}
