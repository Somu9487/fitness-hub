<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Payment;
use App\Models\Attendance;
use App\Models\Membership;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller as BaseController;

class DashboardController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // ✅ Basic stats
        $totalMembers   = Member::count();
        $activeMembers  = Member::where('status', 'active')->count();

        $todayCheckIns  = Attendance::whereDate('check_in', today())->count();

        $monthlyRevenue = Payment::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('status', 'paid')
            ->sum('amount');

        $pendingPayments = Payment::where('status', 'pending')->count();

        // ✅ FIXED (status remove)
        $expiringMemberships = Membership::whereBetween('end_date', [now(), now()->addDays(7)])
            ->count();

        // ✅ Recent data
        $recentMembers = Member::latest()->take(5)->get();

        $todayAttendances = Attendance::with('member')
            ->whereDate('check_in', today())
            ->latest()
            ->take(10)
            ->get();

        // ✅ Revenue chart
        $revenueData = Payment::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->where('status', 'paid')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month');

        // ✅ Month mapping
        $months = collect(range(1, 12))->map(function ($m) use ($revenueData) {
            return [
                'label' => date('M', mktime(0, 0, 0, $m, 1)),
                'value' => $revenueData[$m] ?? 0
            ];
        });

        return view('dashboard.index', compact(
            'totalMembers',
            'activeMembers',
            'todayCheckIns',
            'monthlyRevenue',
            'pendingPayments',
            'expiringMemberships',
            'recentMembers',
            'todayAttendances',
            'months'
        ));
    }
}