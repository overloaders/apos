<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DashboardCache
{
    /**
     * Clear all dashboard cache keys for today (and current week/month).
     */
    public static function clear(): void
    {
        $today = Carbon::today();
        $todayStr = $today->toDateString();
        $weekKey = Carbon::now()->startOfWeek()->toDateString();
        $monthKey = $today->format('Y_m');

        $keys = [
            "dashboard.today_sales.{$todayStr}",
            "dashboard.today_transactions.{$todayStr}",
            "dashboard.today_cogs.{$todayStr}",
            "dashboard.today_expenses.{$todayStr}",
            "dashboard.low_stock_count",
            "dashboard.low_stock_products",
            "dashboard.total_members",
            "dashboard.recent_sales.{$todayStr}",
            "dashboard.weekly_chart.{$weekKey}",
            "dashboard.monthly_sales.{$monthKey}",
            "dashboard.monthly_profit_chart.{$monthKey}",
        ];

        foreach ($keys as $key) {
            Cache::forget($key);
        }
    }
}
