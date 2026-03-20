<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', '30'); // days

        // General stats
        $totalVisits = Visit::where('created_at', '>=', now()->subDays($period))->count();
        $uniqueVisitors = Visit::where('created_at', '>=', now()->subDays($period))
            ->distinct('ip_address')->count('ip_address');
        $todayVisits = Visit::whereDate('created_at', today())->count();
        $todayUnique = Visit::whereDate('created_at', today())
            ->distinct('ip_address')->count('ip_address');

        // Visits per day (last N days)
        $visitsPerDay = Visit::where('created_at', '>=', now()->subDays($period))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as total'), DB::raw('COUNT(DISTINCT ip_address) as unique_visitors'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Visits per month (last 12 months)
        $visitsPerMonth = Visit::where('created_at', '>=', now()->subMonths(12))
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw('COUNT(*) as total'),
                DB::raw('COUNT(DISTINCT ip_address) as unique_visitors')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Most visited pages
        $topPages = Visit::where('created_at', '>=', now()->subDays($period))
            ->select('url', DB::raw('COUNT(*) as visits'))
            ->groupBy('url')
            ->orderByDesc('visits')
            ->limit(10)
            ->get();

        // Device breakdown
        $devices = Visit::where('created_at', '>=', now()->subDays($period))
            ->select('device_type', DB::raw('COUNT(*) as total'))
            ->groupBy('device_type')
            ->get()
            ->pluck('total', 'device_type');

        // Hourly distribution (for today)
        $hourlyVisits = Visit::whereDate('created_at', today())
            ->select(DB::raw('HOUR(created_at) as hour'), DB::raw('COUNT(*) as total'))
            ->groupBy('hour')
            ->orderBy('hour')
            ->get()
            ->pluck('total', 'hour');

        // ==========================================
        // SECURITY / HACKER DETECTION
        // ==========================================

        $suspiciousCount = Visit::where('is_suspicious', true)
            ->where('created_at', '>=', now()->subDays($period))
            ->count();

        $suspiciousVisits = Visit::where('is_suspicious', true)
            ->where('created_at', '>=', now()->subDays($period))
            ->latest()
            ->limit(50)
            ->get();

        // Suspicious IPs ranked by frequency
        $suspiciousIps = Visit::where('is_suspicious', true)
            ->where('created_at', '>=', now()->subDays($period))
            ->select('ip_address', DB::raw('COUNT(*) as attempts'), DB::raw('MAX(created_at) as last_attempt'))
            ->groupBy('ip_address')
            ->orderByDesc('attempts')
            ->limit(20)
            ->get();

        // 404 errors (potential scanning)
        $notFoundCount = Visit::where('status_code', 404)
            ->where('created_at', '>=', now()->subDays($period))
            ->count();

        // Attack types breakdown
        $attackTypes = Visit::where('is_suspicious', true)
            ->where('created_at', '>=', now()->subDays($period))
            ->select('suspicious_reason', DB::raw('COUNT(*) as total'))
            ->groupBy('suspicious_reason')
            ->orderByDesc('total')
            ->get();

        // Suspicious activity per day
        $suspiciousPerDay = Visit::where('is_suspicious', true)
            ->where('created_at', '>=', now()->subDays($period))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top referers
        $topReferers = Visit::where('created_at', '>=', now()->subDays($period))
            ->whereNotNull('referer')
            ->where('referer', '!=', '')
            ->select('referer', DB::raw('COUNT(*) as visits'))
            ->groupBy('referer')
            ->orderByDesc('visits')
            ->limit(10)
            ->get();

        return view('admin.statistics', compact(
            'period', 'totalVisits', 'uniqueVisitors', 'todayVisits', 'todayUnique',
            'visitsPerDay', 'visitsPerMonth', 'topPages', 'devices', 'hourlyVisits',
            'suspiciousCount', 'suspiciousVisits', 'suspiciousIps', 'notFoundCount',
            'attackTypes', 'suspiciousPerDay', 'topReferers'
        ));
    }
}
