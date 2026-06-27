<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Member;
use App\Models\Sale;
use App\Models\Stock;
use App\Models\Expense;
use App\Models\SalesTarget;
use App\Models\PurchaseRequest;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DashboardController extends Controller
{
    private const CACHE_TTL_SHORT = 300;   // 5 minutes
    private const CACHE_TTL_MEDIUM = 1800; // 30 minutes
    private const CACHE_TTL_LONG = 7200;   // 2 hours

    public function index()
    {
        $today = Carbon::today();
        $todayStr = $today->toDateString();

        // ── Short TTL (5 min): realtime data ──
        $todaySalesTotal = Cache::remember("dashboard.today_sales.{$todayStr}", self::CACHE_TTL_SHORT, function () use ($today) {
            return Sale::whereDate('sale_date', $today)
                ->where('status', 'completed')
                ->sum('total');
        });

        $todayTransactionCount = Cache::remember("dashboard.today_transactions.{$todayStr}", self::CACHE_TTL_SHORT, function () use ($today) {
            return Sale::whereDate('sale_date', $today)
                ->where('status', 'completed')
                ->count();
        });

        $todayCOGS = Cache::remember("dashboard.today_cogs.{$todayStr}", self::CACHE_TTL_SHORT, function () use ($today) {
            return SaleItem::whereHas('sale', function ($q) use ($today) {
                    $q->where('status', 'completed')
                        ->whereDate('sale_date', $today);
                })
                ->join('products', 'sale_items.product_id', '=', 'products.id')
                ->sum(DB::raw('sale_items.quantity * products.cost_price'));
        });

        $todayExpenses = Cache::remember("dashboard.today_expenses.{$todayStr}", self::CACHE_TTL_SHORT, function () use ($today) {
            return Expense::where('status', 'approved')
                ->whereDate('expense_date', $today)
                ->sum('amount');
        });

        $todayGrossProfit = $todaySalesTotal - $todayCOGS;
        $todayNetProfit = $todayGrossProfit - $todayExpenses;

        $lowStockCount = Cache::remember('dashboard.low_stock_count', self::CACHE_TTL_SHORT, function () {
            return Product::active()->lowStock()->count();
        });

        $lowStockProducts = Cache::remember('dashboard.low_stock_products', self::CACHE_TTL_SHORT, function () {
            return Stock::with(['product.category', 'product.unit', 'warehouse'])
                ->whereHas('product', function ($q) {
                    $q->where('is_active', true)->where('min_stock', '>', 0);
                })
                ->whereRaw('quantity <= (SELECT min_stock FROM products WHERE products.id = stocks.product_id)')
                ->where('quantity', '>', 0)
                ->orderBy('quantity')
                ->get()
                ->unique('product_id')
                ->take(20);
        });

        $totalMembers = Cache::remember('dashboard.total_members', self::CACHE_TTL_SHORT, function () {
            return Member::where('is_active', true)->count();
        });

        $recentSales = Cache::remember("dashboard.recent_sales.{$todayStr}", self::CACHE_TTL_SHORT, function () use ($today) {
            return Sale::with('member')
                ->whereDate('sale_date', $today)
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
        });

        // ── Medium TTL (30 min): chart data ──
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $weekKey = $startOfWeek->toDateString();

        $salesChartData = Cache::remember("dashboard.weekly_chart.{$weekKey}", self::CACHE_TTL_MEDIUM, function () use ($startOfWeek, $endOfWeek) {
            return Sale::whereBetween('sale_date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
                ->where('status', 'completed')
                ->select(
                    DB::raw('DATE(sale_date) as sale_date'),
                    DB::raw('SUM(total) as total')
                )
                ->groupBy(DB::raw('DATE(sale_date)'))
                ->orderBy('sale_date')
                ->get()
                ->keyBy('sale_date');
        });

        $monthlySales = Cache::remember("dashboard.monthly_sales.{$today->format('Y_m')}", self::CACHE_TTL_MEDIUM, function () use ($today) {
            return Sale::whereMonth('sale_date', $today->month)
                ->whereYear('sale_date', $today->year)
                ->where('status', 'completed')
                ->sum('total');
        });

        // ── Long TTL (2 hours): historical data ──
        $monthlyProfitChart = Cache::remember('dashboard.monthly_profit_chart.' . $today->format('Y_m'), self::CACHE_TTL_LONG, function () {
            $chart = [];
            for ($i = 5; $i >= 0; $i--) {
                $m = Carbon::now()->subMonths($i);
                $mStart = $m->copy()->startOfMonth();
                $mEnd = $m->copy()->endOfMonth();

                $mSales = Sale::where('status', 'completed')
                    ->whereBetween('sale_date', [$mStart, $mEnd])
                    ->sum('total');

                $mCOGS = SaleItem::whereHas('sale', function ($q) use ($mStart, $mEnd) {
                        $q->where('status', 'completed')
                            ->whereBetween('sale_date', [$mStart, $mEnd]);
                    })
                    ->join('products', 'sale_items.product_id', '=', 'products.id')
                    ->sum(DB::raw('sale_items.quantity * products.cost_price'));

                $mExpenses = Expense::where('status', 'approved')
                    ->whereBetween('expense_date', [$mStart, $mEnd])
                    ->sum('amount');

                $chart[] = [
                    'month' => $m->translatedFormat('M Y'),
                    'sales' => (float) $mSales,
                    'cogs' => (float) $mCOGS,
                    'expenses' => (float) $mExpenses,
                    'profit' => (float) ($mSales - $mCOGS - $mExpenses),
                ];
            }
            return $chart;
        });

        // ── Sales targets & pending counts ──
        $activeTargets = SalesTarget::with('user')
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->get();

        $pendingExpensesCount = Expense::where('status', 'pending')->count();
        $pendingPurchaseRequestsCount = PurchaseRequest::where('status', 'pending')->count();

        return view('dashboard', compact(
            'todaySalesTotal',
            'todayTransactionCount',
            'todayGrossProfit',
            'todayNetProfit',
            'lowStockCount',
            'lowStockProducts',
            'totalMembers',
            'recentSales',
            'salesChartData',
            'monthlySales',
            'monthlyProfitChart',
            'activeTargets',
            'pendingExpensesCount',
            'pendingPurchaseRequestsCount'
        ));
    }
}
