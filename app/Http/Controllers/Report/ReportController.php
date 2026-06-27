<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseReceivingItem;
use App\Models\Stock;
use App\Models\Expense;
use App\Models\CompanySetting;
use App\Models\Product;
use App\Models\Category;
use App\Models\Warehouse;
use App\Models\Supplier;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReceiving;
use App\Models\ExpenseCategory;
use App\Traits\ExcelExportable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    use ExcelExportable;
    public function sales(Request $request)
    {
        [$dateFrom, $dateTo] = $this->getDateRange($request);

        $query = Sale::with(['member', 'user', 'items.product'])
            ->where('status', 'completed')
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo);

        if ($request->filled('search')) {
            $query->where('code', 'like', "%{$request->search}%");
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('cashier_id')) {
            $query->where('user_id', $request->cashier_id);
        }

        $salesData = $query->orderBy('created_at', 'desc')->paginate(20);

        $summary = Sale::where('status', 'completed')
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->selectRaw('COUNT(*) as transaction_count')
            ->selectRaw('COALESCE(SUM(total), 0) as total_sales')
            ->selectRaw('COALESCE(SUM(discount_amount), 0) as total_discount')
            ->selectRaw('COALESCE(SUM(subtotal), 0) as total_subtotal')
            ->selectRaw('COALESCE(SUM(tax_amount), 0) as total_tax')
            ->first();

        $totalSales = $summary->total_sales ?? 0;
        $totalTransactions = $summary->transaction_count ?? 0;
        $totalDiscount = $summary->total_discount ?? 0;
        $totalSubtotal = $summary->total_subtotal ?? 0;
        $totalTax = $summary->total_tax ?? 0;
        $avgTransaction = $totalTransactions > 0 ? $totalSales / $totalTransactions : 0;

        // Chart data
        $dailySales = Sale::where('status', 'completed')
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COALESCE(SUM(total), 0) as total')
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        $chartLabels = $dailySales->pluck('date')->map(fn($d) => Carbon::parse($d)->format('d/m'))->toArray();
        $chartData = $dailySales->pluck('total')->toArray();

        $categories = \App\Models\Category::orderBy('name')->get();

        if ($request->export === 'excel') {
            $allSales = Sale::with(['member', 'user', 'items.product'])
                ->where('status', 'completed')
                ->whereDate('created_at', '>=', $dateFrom)
                ->whereDate('created_at', '<=', $dateTo)
                ->orderBy('created_at')
                ->get();
            $headers = ['Kode', 'Tanggal', 'Member', 'Subtotal', 'Diskon', 'Pajak', 'Total', 'Bayar', 'Kembali', 'Status'];
            $rows = [];
            foreach ($allSales as $s) {
                $rows[] = [
                    $s->code,
                    $s->created_at->format('d/m/Y H:i'),
                    $s->member ? $s->member->name : '-',
                    $s->subtotal,
                    $s->discount_amount,
                    $s->tax_amount,
                    $s->total,
                    $s->amount_paid,
                    $s->change_amount,
                    $s->status,
                ];
            }
            return $this->exportToExcel($rows, $headers, "laporan_penjualan_{$dateFrom}_{$dateTo}");
        }

        if ($request->export === 'csv') {
            return $this->exportSalesCsv($dateFrom, $dateTo);
        }

        return view('reports.sales', compact(
            'salesData', 'totalSales', 'totalTransactions', 'totalDiscount', 'avgTransaction',
            'chartLabels', 'chartData', 'totalSubtotal', 'totalTax',
            'dateFrom', 'dateTo', 'categories'
        ));
    }

    public function salesPrint(Request $request)
    {
        [$dateFrom, $dateTo] = $this->getDateRange($request);

        $sales = Sale::with(['member', 'user', 'items.product'])
            ->where('status', 'completed')
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->orderBy('created_at')
            ->get();

        $items = collect();
        $saleSummary = [];
        foreach ($sales as $sale) {
            $saleSummary[] = [
                'code' => $sale->code,
                'subtotal' => $sale->subtotal,
                'discount_amount' => $sale->discount_amount,
                'tax_amount' => $sale->tax_amount,
                'total' => $sale->total,
            ];
            foreach ($sale->items as $item) {
                $items->push([
                    'date' => $sale->created_at->format('d/m/Y H:i'),
                    'nota' => $sale->code,
                    'kasir' => $sale->user->name ?? '-',
                    'barcode' => $item->product->barcode ?? '-',
                    'produk' => $item->product->name ?? '-',
                    'keterangan' => $item->product->description ?? '-',
                    'harga' => $item->unit_price,
                    'qty' => $item->quantity,
                    'diskon' => $item->discount_amount,
                    'subtotal' => $item->subtotal,
                ]);
            }
        }

        $totalSales = $sales->sum('total');
        $totalTransactions = $sales->count();
        $totalDiscount = $items->sum('diskon');
        $totalQty = $items->sum('qty');

        $settings = CompanySetting::instance();

        return view('reports.sales_print', compact('items', 'saleSummary', 'totalSales', 'totalTransactions', 'totalDiscount', 'totalQty', 'dateFrom', 'dateTo', 'settings'));
    }

    public function salesDetail(Sale $sale)
    {
        $sale->load(['member', 'user', 'items.product']);

        return view('reports.sales_detail', compact('sale'));
    }

    private function exportSalesCsv(string $dateFrom, string $dateTo)
    {
        $sales = Sale::with(['member', 'items'])
            ->where('status', 'completed')
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->orderBy('created_at')
            ->get();

        $headers = ['Kode', 'Tanggal', 'Member', 'Subtotal', 'Diskon', 'Pajak', 'Total', 'Bayar', 'Kembali', 'Status'];
        $rows = [];
        foreach ($sales as $sale) {
            $rows[] = [
                $sale->code,
                $sale->created_at->format('d/m/Y H:i'),
                $sale->member ? $sale->member->name : '-',
                $sale->subtotal,
                $sale->discount_amount,
                $sale->tax_amount,
                $sale->total,
                $sale->amount_paid,
                $sale->change_amount,
                $sale->status,
            ];
        }

        return $this->exportCsv($headers, $rows, "laporan_penjualan_{$dateFrom}_{$dateTo}");
    }

    public function purchases(Request $request)
    {
        [$dateFrom, $dateTo] = $this->getDateRange($request);

        $query = PurchaseOrder::with(['supplier', 'items.product'])
            ->withCount('items')
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo);

        if ($request->filled('search')) {
            $query->where('code', 'like', "%{$request->search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        $purchases = $query->orderBy('created_at', 'desc')->paginate(20);

        $summary = PurchaseOrder::whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->when($request->filled('supplier_id'), function ($q) use ($request) {
                $q->where('supplier_id', $request->supplier_id);
            })
            ->selectRaw('COUNT(*) as order_count')
            ->selectRaw('COALESCE(SUM(total), 0) as total_amount')
            ->first();

        $totalItemsReceived = PurchaseReceivingItem::whereHas('purchaseReceiving.purchaseOrder', function ($q) use ($dateFrom, $dateTo, $request) {
            $q->whereDate('created_at', '>=', $dateFrom)
                ->whereDate('created_at', '<=', $dateTo);
            if ($request->filled('supplier_id')) {
                $q->where('supplier_id', $request->supplier_id);
            }
        })->sum('quantity');

        $totalQty = $purchases->sum(fn($p) => $p->items->sum('quantity'));
        $avgOrder = $summary->order_count > 0 ? $summary->total_amount / $summary->order_count : 0;

        if ($request->export === 'excel') {
            $allPurchases = PurchaseOrder::with(['supplier', 'items.product'])
                ->whereDate('created_at', '>=', $dateFrom)
                ->whereDate('created_at', '<=', $dateTo)
                ->when($request->filled('supplier_id'), fn($q) => $q->where('supplier_id', $request->supplier_id))
                ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
                ->orderBy('created_at')
                ->get();
            $headers = ['Tanggal', 'No. Pesanan', 'Supplier', 'Barcode', 'Produk', 'Qty', 'Diterima', 'Diretur', 'Harga', 'Diskon', 'Subtotal'];
            $rows = [];
            foreach ($allPurchases as $p) {
                foreach ($p->items as $item) {
                    $rows[] = [
                        $p->order_date->format('d/m/Y'),
                        $p->code,
                        $p->supplier->name ?? '-',
                        $item->product->barcode ?? '-',
                        $item->product->name ?? '-',
                        $item->quantity,
                        $item->received_quantity,
                        $item->returned_quantity ?? 0,
                        $item->unit_price,
                        $item->discount_percent . '%',
                        $item->subtotal,
                    ];
                }
            }
            return $this->exportToExcel($rows, $headers, "laporan_pembelian_{$dateFrom}_{$dateTo}");
        }

        $suppliers = \App\Models\Supplier::orderBy('name')->get();

        return view('reports.purchases', compact('purchases', 'summary', 'dateFrom', 'dateTo', 'suppliers', 'totalItemsReceived', 'avgOrder', 'totalQty'));
    }

    public function purchasesPrint(Request $request)
    {
        [$dateFrom, $dateTo] = $this->getDateRange($request);

        $query = PurchaseOrder::with(['supplier', 'items.product'])
            ->withCount('items')
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo);

        if ($request->filled('search')) {
            $query->where('code', 'like', "%{$request->search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        $purchases = $query->orderBy('created_at', 'desc')->get();

        $summary = PurchaseOrder::whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->when($request->filled('supplier_id'), function ($q) use ($request) {
                $q->where('supplier_id', $request->supplier_id);
            })
            ->selectRaw('COUNT(*) as order_count')
            ->selectRaw('COALESCE(SUM(total), 0) as total_amount')
            ->first();

        $totalItemsReceived = PurchaseReceivingItem::whereHas('purchaseReceiving.purchaseOrder', function ($q) use ($dateFrom, $dateTo, $request) {
            $q->whereDate('created_at', '>=', $dateFrom)
                ->whereDate('created_at', '<=', $dateTo);
            if ($request->filled('supplier_id')) {
                $q->where('supplier_id', $request->supplier_id);
            }
        })->sum('quantity');

        $totalQty = $purchases->sum(fn($p) => $p->items->sum('quantity'));
        $avgOrder = $summary->order_count > 0 ? $summary->total_amount / $summary->order_count : 0;
        $settings = CompanySetting::instance();

        return view('reports.purchases_print', compact('purchases', 'summary', 'dateFrom', 'dateTo', 'totalItemsReceived', 'avgOrder', 'settings', 'totalQty'));
    }

    public function stocks(Request $request)
    {
        $query = Stock::with(['product.unit', 'product.category', 'warehouse']);

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        $stocks = $query->orderBy('warehouse_id')
            ->orderBy('product_id')
            ->paginate(20);

        $totalValue = Stock::selectRaw('SUM(stocks.quantity * stocks.average_cost) as total_value')
            ->join('products', 'stocks.product_id', '=', 'products.id')
            ->when($request->filled('warehouse_id'), function ($q) use ($request) {
                $q->where('stocks.warehouse_id', $request->warehouse_id);
            })
            ->first()
            ->total_value ?? 0;

        $warehouses = \App\Models\Warehouse::where('is_active', true)->orderBy('name')->get();
        $categories = \App\Models\Category::orderBy('name')->get();

        $allStocks = Stock::when($request->filled('warehouse_id'), function ($q) use ($request) {
            $q->where('warehouse_id', $request->warehouse_id);
        })->get();

        $lowStockCount = $allStocks->filter(function ($s) {
            return $s->quantity > 0 && $s->quantity <= ($s->product->min_stock ?? 0);
        })->count();

        $emptyStockCount = $allStocks->filter(function ($s) {
            return $s->quantity == 0;
        })->count();

        if ($request->export === 'excel') {
            $allStocks = Stock::with(['product.unit', 'product.category', 'warehouse'])
                ->when($request->filled('warehouse_id'), fn($q) => $q->where('warehouse_id', $request->warehouse_id))
                ->when($request->filled('category_id'), fn($q) => $q->whereHas('product', fn($sq) => $sq->where('category_id', $request->category_id)))
                ->when($request->filled('search'), function ($q) use ($request) {
                    $search = $request->search;
                    $q->whereHas('product', fn($sq) => $sq->where('name', 'like', "%{$search}%")->orWhere('barcode', 'like', "%{$search}%"));
                })
                ->orderBy('warehouse_id')->orderBy('product_id')->get();
            $headers = ['Barcode', 'Nama Produk', 'Kategori', 'Gudang', 'Stok', 'Minimum', 'Status', 'Nilai'];
            $rows = [];
            foreach ($allStocks as $s) {
                $status = $s->quantity == 0 ? 'Kosong' : ($s->quantity <= ($s->product->min_stock ?? 0) ? 'Menipis' : 'Normal');
                $rows[] = [
                    $s->product->barcode ?? '-',
                    $s->product->name ?? '-',
                    $s->product->category->name ?? '-',
                    $s->warehouse->name ?? '-',
                    $s->quantity,
                    $s->product->min_stock ?? 0,
                    $status,
                    $s->quantity * ($s->average_cost ?? 0),
                ];
            }
            return $this->exportToExcel($rows, $headers, "laporan_stok_" . Carbon::now()->format('Y-m-d'));
        }

        return view('reports.stocks', compact('stocks', 'totalValue', 'warehouses', 'categories', 'lowStockCount', 'emptyStockCount'));
    }

    public function stocksPrint(Request $request)
    {
        $query = Stock::with(['product.unit', 'product.category', 'warehouse']);

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        $stocks = $query->orderBy('warehouse_id')
            ->orderBy('product_id')
            ->get();

        $totalValue = $stocks->sum(fn($s) => $s->quantity * $s->average_cost);

        $totalItems = $stocks->count();
        $lowStockCount = $stocks->filter(fn($s) => $s->quantity > 0 && $s->quantity <= ($s->product->min_stock ?? 0))->count();
        $emptyStockCount = $stocks->filter(fn($s) => $s->quantity == 0)->count();

        $settings = CompanySetting::instance();

        return view('reports.stocks_print', compact('stocks', 'totalValue', 'totalItems', 'lowStockCount', 'emptyStockCount', 'settings'));
    }

    public function profit(Request $request)
    {
        [$dateFrom, $dateTo] = $this->getDateRange($request);

        $profitData = $this->getProfitData($dateFrom, $dateTo);
        extract($profitData);

        $dailySales = Sale::where('status', 'completed')
            ->whereDate('sale_date', '>=', $dateFrom)
            ->whereDate('sale_date', '<=', $dateTo)
            ->select(
                DB::raw('DATE(sale_date) as date'),
                DB::raw('SUM(total) as revenue')
            )
            ->groupBy(DB::raw('DATE(sale_date)'))
            ->orderBy('date')
            ->get();

        $chartLabels = [];
        $revenueData = [];
        $cogsData = [];
        $profitData = [];
        $period = Carbon::parse($dateFrom);
        $end = Carbon::parse($dateTo);
        while ($period->lte($end)) {
            $key = $period->format('Y-m-d');
            $chartLabels[] = $period->format('d/m');
            $daySales = $dailySales->firstWhere('date', $key);
            $rev = $daySales ? (float) $daySales->revenue : 0;

            $dayCogs = SaleItem::whereHas('sale', function ($q) use ($key) {
                    $q->where('status', 'completed')->whereDate('sale_date', $key);
                })
                ->join('products', 'sale_items.product_id', '=', 'products.id')
                ->sum(DB::raw('sale_items.quantity * products.cost_price'));

            $revenueData[] = $rev;
            $cogsData[] = $dayCogs;
            $profitData[] = $rev - $dayCogs;
            $period->addDay();
        }

        $cogs = $totalCOGS;

        $stockAdjustment = Expense::where('status', 'approved')
            ->whereHas('expenseCategory', fn($q) => $q->where('name', 'Selisih Stok'))
            ->whereDate('expense_date', '>=', $dateFrom)
            ->whereDate('expense_date', '<=', $dateTo)
            ->sum('amount');

        $operationalExpenses = $totalExpenses - $stockAdjustment;

        if ($request->export === 'excel') {
            $headers = ['Keterangan', 'Jumlah'];
            $rows = [
                ['Penjualan Produk', $productSales],
                ['Diskon Diberikan', -$totalDiscount],
                ['Total Pendapatan Bersih', $totalRevenue],
                ['Harga Pokok Penjualan (HPP)', -$cogs],
                ['Laba Kotor', $grossProfit],
                ['Pengeluaran Operasional', -$operationalExpenses],
                ['Penyesuaian Stok', $stockAdjustment],
                ['Laba Bersih', $netProfit],
                ['Margin', $margin . '%'],
            ];
            return $this->exportToExcel($rows, $headers, "laporan_laba_rugi_{$dateFrom}_{$dateTo}");
        }

        return view('reports.profit', compact(
            'totalRevenue', 'totalCOGS', 'totalExpenses', 'grossProfit',
            'netProfit', 'margin', 'dateFrom', 'dateTo',
            'productSales', 'totalDiscount', 'cogs', 'operationalExpenses',
            'chartLabels', 'revenueData', 'cogsData', 'profitData',
            'stockAdjustment'
        ));
    }

    public function profitPrint(Request $request)
    {
        [$dateFrom, $dateTo] = $this->getDateRange($request);

        $profitData = $this->getProfitData($dateFrom, $dateTo);
        extract($profitData);

        $settings = CompanySetting::instance();

        return view('reports.profit_print', compact(
            'totalRevenue', 'totalCOGS', 'totalExpenses', 'grossProfit',
            'netProfit', 'margin', 'dateFrom', 'dateTo', 'settings',
            'productSales', 'totalDiscount', 'stockAdjustment'
        ));
    }

    public function movingStock(Request $request)
    {
        [$dateFrom, $dateTo] = $this->getDateRange($request);

        // Hitung total terjual per produk dalam periode
        $soldQty = SaleItem::select(
                'product_id',
                DB::raw('COALESCE(SUM(quantity), 0) as total_sold')
            )
            ->whereHas('sale', function ($q) use ($dateFrom, $dateTo) {
                $q->where('status', 'completed')
                    ->whereDate('sale_date', '>=', $dateFrom)
                    ->whereDate('sale_date', '<=', $dateTo);
            })
            ->groupBy('product_id')
            ->pluck('total_sold', 'product_id');

        // Query produk
        $query = Product::with(['category', 'unit', 'stocks'])->where('is_active', true);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('name')->paginate(20);

        // Klasifikasi
        $movingQties = $soldQty->filter(fn($q) => $q > 0)->sort()->values();
        $count = $movingQties->count();
        if ($count > 0) {
            $q1 = $this->percentile($movingQties->toArray(), 25);
            $q3 = $this->percentile($movingQties->toArray(), 75);
        } else {
            $q1 = $q3 = 0;
        }

        $periodMonths = max(1, Carbon::parse($dateFrom)->diffInMonths(Carbon::parse($dateTo)) + 1);

        $categories = Category::orderBy('name')->get();

        if ($request->export === 'excel') {
            $allProducts = Product::with(['category', 'unit', 'stocks'])->where('is_active', true)
                ->when($request->filled('category_id'), fn($q) => $q->where('category_id', $request->category_id))
                ->when($request->filled('search'), function ($q) use ($request) {
                    $s = $request->search;
                    $q->where(fn($sq) => $sq->where('name', 'like', "%{$s}%")->orWhere('barcode', 'like', "%{$s}%"));
                })->orderBy('name')->get();
            $headers = ['Barcode', 'Nama Produk', 'Kategori', 'Stok Saat Ini', 'Terjual', 'Rata-rata/Bulan', 'Klasifikasi'];
            $rows = [];
            foreach ($allProducts as $p) {
                $sold = $soldQty[$p->id] ?? 0;
                $avgMonthly = $periodMonths > 0 ? round($sold / $periodMonths, 1) : 0;
                $class = $sold == 0 ? 'Not Moving' : ($sold < $q1 ? 'Slow Moving' : ($sold < $q3 ? 'Moving' : 'Fast Moving'));
                $rows[] = [
                    $p->barcode ?? '-',
                    $p->name,
                    $p->category->name ?? '-',
                    $p->stocks->sum('quantity'),
                    $sold,
                    $avgMonthly,
                    $class,
                ];
            }
            return $this->exportToExcel($rows, $headers, "laporan_pergerakan_stok_{$dateFrom}_{$dateTo}");
        }

        return view('reports.moving_stock', compact(
            'products', 'soldQty', 'q1', 'q3', 'dateFrom', 'dateTo',
            'categories', 'periodMonths'
        ));
    }

    public function movingStockPrint(Request $request)
    {
        [$dateFrom, $dateTo] = $this->getDateRange($request);

        $soldQty = SaleItem::select(
                'product_id',
                DB::raw('COALESCE(SUM(quantity), 0) as total_sold')
            )
            ->whereHas('sale', function ($q) use ($dateFrom, $dateTo) {
                $q->where('status', 'completed')
                    ->whereDate('sale_date', '>=', $dateFrom)
                    ->whereDate('sale_date', '<=', $dateTo);
            })
            ->groupBy('product_id')
            ->pluck('total_sold', 'product_id');

        $query = Product::with(['category', 'unit', 'stocks'])->where('is_active', true);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('name')->get();

        $movingQties = $soldQty->filter(fn($q) => $q > 0)->sort()->values();
        $count = $movingQties->count();
        if ($count > 0) {
            $q1 = $this->percentile($movingQties->toArray(), 25);
            $q3 = $this->percentile($movingQties->toArray(), 75);
        } else {
            $q1 = $q3 = 0;
        }

        $periodMonths = max(1, Carbon::parse($dateFrom)->diffInMonths(Carbon::parse($dateTo)) + 1);
        $settings = CompanySetting::instance();

        return view('reports.moving_stock_print', compact(
            'products', 'soldQty', 'q1', 'q3', 'dateFrom', 'dateTo',
            'periodMonths', 'settings'
        ));
    }

    private function percentile(array $data, float $percentile): float
    {
        if (empty($data)) return 0;
        sort($data);
        $index = ($percentile / 100) * (count($data) - 1);
        $floor = floor($index);
        $ceil = ceil($index);
        if ($floor == $ceil) return $data[$floor];
        return $data[$floor] + ($index - $floor) * ($data[$ceil] - $data[$floor]);
    }

    public function purchaseReturns(Request $request)
    {
        [$dateFrom, $dateTo] = $this->getDateRange($request);

        $query = PurchaseReturn::with(['purchaseOrder', 'supplier', 'items.product', 'user']);

        if ($request->filled('search')) {
            $query->where('code', 'like', "%{$request->search}%");
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        $returns = $query->whereDate('return_date', '>=', $dateFrom)
            ->whereDate('return_date', '<=', $dateTo)
            ->orderBy('return_date', 'desc')
            ->paginate(20);

        $summary = PurchaseReturn::whereDate('return_date', '>=', $dateFrom)
            ->whereDate('return_date', '<=', $dateTo)
            ->selectRaw('COUNT(*) as return_count')
            ->first();

        $grandQty = 0;
        $grandTotal = 0;
        $returnCount = 0;
        foreach ($returns as $ret) {
            $ret->load('items');
            $returnCount++;
            foreach ($ret->items as $item) {
                $grandQty += $item->quantity;
                $grandTotal += $item->quantity * $item->unit_price;
            }
        }

        if ($request->export === 'excel') {
            $allReturns = PurchaseReturn::with(['purchaseOrder', 'supplier', 'items.product', 'user'])
                ->when($request->filled('supplier_id'), fn($q) => $q->where('supplier_id', $request->supplier_id))
                ->whereDate('return_date', '>=', $dateFrom)->whereDate('return_date', '<=', $dateTo)
                ->orderBy('return_date', 'desc')->get();
            $headers = ['Tgl Retur', 'No. Retur', 'No. PO', 'Supplier', 'Barcode', 'Produk', 'Qty', 'Harga', 'Subtotal', 'Alasan', 'Petugas'];
            $rows = [];
            foreach ($allReturns as $ret) {
                foreach ($ret->items as $item) {
                    $rows[] = [
                        $ret->return_date->format('d/m/Y'),
                        $ret->code,
                        $ret->purchaseOrder->code ?? '-',
                        $ret->supplier->name ?? '-',
                        $item->product->barcode ?? '-',
                        $item->product->name ?? '-',
                        $item->quantity,
                        $item->unit_price,
                        $item->quantity * $item->unit_price,
                        $item->reason ?? '-',
                        $ret->user->name ?? '-',
                    ];
                }
            }
            return $this->exportToExcel($rows, $headers, "laporan_retur_pembelian_{$dateFrom}_{$dateTo}");
        }

        $suppliers = Supplier::orderBy('name')->get();

        return view('reports.purchase_returns', compact(
            'returns', 'summary', 'dateFrom', 'dateTo',
            'grandQty', 'grandTotal', 'suppliers', 'returnCount'
        ));
    }

    public function purchaseReturnsPrint(Request $request)
    {
        [$dateFrom, $dateTo] = $this->getDateRange($request);

        $query = PurchaseReturn::with(['purchaseOrder', 'supplier', 'items.product', 'user']);

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        $returns = $query->whereDate('return_date', '>=', $dateFrom)
            ->whereDate('return_date', '<=', $dateTo)
            ->orderBy('return_date', 'desc')
            ->get();

        $grandQty = 0;
        $grandTotal = 0;
        foreach ($returns as $ret) {
            $ret->load('items');
            foreach ($ret->items as $item) {
                $grandQty += $item->quantity;
                $grandTotal += $item->quantity * $item->unit_price;
            }
        }

        $suppliers = Supplier::orderBy('name')->get();
        $settings = CompanySetting::instance();

        return view('reports.purchase_returns_print', compact(
            'returns', 'dateFrom', 'dateTo',
            'grandQty', 'grandTotal', 'suppliers', 'settings'
        ));
    }

    public function purchaseReceivings(Request $request)
    {
        [$dateFrom, $dateTo] = $this->getDateRange($request);

        $query = PurchaseReceiving::with(['purchaseOrder.supplier', 'warehouse', 'items.product', 'user'])
            ->whereDate('receiving_date', '>=', $dateFrom)
            ->whereDate('receiving_date', '<=', $dateTo);

        if ($request->filled('supplier_id')) {
            $query->whereHas('purchaseOrder', fn($q) => $q->where('supplier_id', $request->supplier_id));
        }

        $receivings = $query->orderBy('receiving_date', 'desc')->paginate(20);

        $grandQty = 0;
        $grandTotal = 0;
        foreach ($receivings as $rcv) {
            foreach ($rcv->items as $item) {
                $grandQty += $item->quantity;
                $grandTotal += $item->subtotal;
            }
        }

        if ($request->export === 'excel') {
            $allReceivings = PurchaseReceiving::with(['purchaseOrder.supplier', 'warehouse', 'items.product', 'user'])
                ->when($request->filled('supplier_id'), fn($q) => $q->whereHas('purchaseOrder', fn($sq) => $sq->where('supplier_id', $request->supplier_id)))
                ->whereDate('receiving_date', '>=', $dateFrom)->whereDate('receiving_date', '<=', $dateTo)
                ->orderBy('receiving_date', 'desc')->get();
            $headers = ['Tgl Terima', 'No. Terima', 'No. PO', 'Supplier', 'Barcode', 'Produk', 'Qty', 'Harga', 'Subtotal', 'Penerima'];
            $rows = [];
            foreach ($allReceivings as $rcv) {
                foreach ($rcv->items as $item) {
                    $rows[] = [
                        Carbon::parse($rcv->receiving_date)->format('d/m/Y'),
                        $rcv->code,
                        $rcv->purchaseOrder->code ?? '-',
                        $rcv->purchaseOrder->supplier->name ?? '-',
                        $item->product->barcode ?? '-',
                        $item->product->name ?? '-',
                        $item->quantity,
                        $item->unit_price,
                        $item->subtotal,
                        $rcv->user->name ?? '-',
                    ];
                }
            }
            return $this->exportToExcel($rows, $headers, "laporan_penerimaan_{$dateFrom}_{$dateTo}");
        }

        $suppliers = Supplier::orderBy('name')->get();

        return view('reports.purchase_receivings', compact(
            'receivings', 'dateFrom', 'dateTo', 'grandQty', 'grandTotal', 'suppliers'
        ));
    }

    public function purchaseReceivingsPrint(Request $request)
    {
        [$dateFrom, $dateTo] = $this->getDateRange($request);

        $query = PurchaseReceiving::with(['purchaseOrder.supplier', 'warehouse', 'items.product', 'user'])
            ->whereDate('receiving_date', '>=', $dateFrom)
            ->whereDate('receiving_date', '<=', $dateTo);

        if ($request->filled('supplier_id')) {
            $query->whereHas('purchaseOrder', fn($q) => $q->where('supplier_id', $request->supplier_id));
        }

        $receivings = $query->orderBy('receiving_date', 'desc')->get();

        $grandQty = 0;
        $grandTotal = 0;
        foreach ($receivings as $rcv) {
            foreach ($rcv->items as $item) {
                $grandQty += $item->quantity;
                $grandTotal += $item->subtotal;
            }
        }

        $suppliers = Supplier::orderBy('name')->get();
        $settings = CompanySetting::instance();

        return view('reports.purchase_receivings_print', compact(
            'receivings', 'dateFrom', 'dateTo', 'grandQty', 'grandTotal', 'suppliers', 'settings'
        ));
    }

    public function productMargin(Request $request)
    {
        $categoryId = $request->category_id;
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;

        $query = Product::with(['category', 'unit'])->where('is_active', true);

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->orderBy('name')->paginate(20);

        foreach ($products as $product) {
            $product->margin_amount = ($product->selling_price ?? 0) - ($product->cost_price ?? 0);
            $product->margin_percent = $product->cost_price > 0
                ? round(($product->margin_amount / $product->cost_price) * 100, 2)
                : 0;
        }

        $categories = Category::orderBy('name')->get();

        if ($request->export === 'excel') {
            $allProducts = Product::with(['category', 'unit'])->where('is_active', true)
                ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
                ->orderBy('name')->get();
            $headers = ['Kode', 'Nama Produk', 'Kategori', 'Harga Modal', 'Harga Jual', 'Harga Member', 'Margin (Rp)', 'Margin (%)'];
            $rows = [];
            foreach ($allProducts as $p) {
                $marginAmount = ($p->selling_price ?? 0) - ($p->cost_price ?? 0);
                $marginPercent = $p->cost_price > 0 ? round(($marginAmount / $p->cost_price) * 100, 2) : 0;
                $rows[] = [
                    $p->code,
                    $p->name,
                    $p->category->name ?? '-',
                    $p->cost_price ?? 0,
                    $p->selling_price ?? 0,
                    $p->member_price ?? 0,
                    $marginAmount,
                    $marginPercent . '%',
                ];
            }
            return $this->exportToExcel($rows, $headers, "laporan_margin_produk");
        }

        if ($request->export === 'csv') {
            $allProducts = Product::with(['category', 'unit'])->where('is_active', true)
                ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
                ->orderBy('name')->get();
            $csvHeaders = ['Kode', 'Nama Produk', 'Kategori', 'Harga Modal', 'Harga Jual', 'Harga Member', 'Margin (Rp)', 'Margin (%)'];
            $rows = [];
            foreach ($allProducts as $p) {
                $marginAmount = ($p->selling_price ?? 0) - ($p->cost_price ?? 0);
                $marginPercent = $p->cost_price > 0 ? round(($marginAmount / $p->cost_price) * 100, 2) : 0;
                $rows[] = [
                    $p->code, $p->name, $p->category->name ?? '-',
                    $p->cost_price ?? 0, $p->selling_price ?? 0, $p->member_price ?? 0,
                    $marginAmount, $marginPercent . '%',
                ];
            }
            return $this->exportCsv($csvHeaders, $rows, 'laporan_margin_produk');
        }

        return view('reports.product-margin', compact('products', 'categories', 'dateFrom', 'dateTo'));
    }

    public function ppn(Request $request)
    {
        $month = $request->month ?? Carbon::now()->format('Y-m');

        $dateFrom = Carbon::parse($month)->startOfMonth()->format('Y-m-d');
        $dateTo = Carbon::parse($month)->endOfMonth()->format('Y-m-d');

        $query = Sale::with(['member', 'user'])
            ->where('status', 'completed')
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo);

        $sales = $query->orderBy('created_at')->get();

        $totalSubtotal = $sales->sum('subtotal');
        $totalTax = $sales->sum('tax_amount');
        $totalTransactions = $sales->count();

        if ($request->export === 'excel') {
            $headers = ['Tanggal', 'No Faktur', 'Member', 'Subtotal', 'PPN', 'Total'];
            $rows = [];
            foreach ($sales as $s) {
                $rows[] = [
                    $s->created_at->format('d/m/Y H:i'),
                    $s->code,
                    $s->member ? $s->member->name : '-',
                    $s->subtotal,
                    $s->tax_amount,
                    $s->total,
                ];
            }
            $rows[] = ['TOTAL', '', '', $totalSubtotal, $totalTax, $sales->sum('total')];
            return $this->exportToExcel($rows, $headers, "laporan_ppn_{$month}");
        }

        if ($request->export === 'csv') {
            $csvHeaders = ['Tanggal', 'No Faktur', 'Member', 'Subtotal', 'PPN', 'Total'];
            $rows = [];
            foreach ($sales as $s) {
                $rows[] = [
                    $s->created_at->format('d/m/Y H:i'),
                    $s->code,
                    $s->member ? $s->member->name : '-',
                    $s->subtotal,
                    $s->tax_amount,
                    $s->total,
                ];
            }
            $rows[] = ['TOTAL', '', '', $totalSubtotal, $totalTax, $sales->sum('total')];
            return $this->exportCsv($csvHeaders, $rows, "laporan_ppn_{$month}");
        }

        return view('reports.ppn', compact('sales', 'totalSubtotal', 'totalTax', 'totalTransactions', 'month'));
    }

    public function purchasePayments(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->format('Y-m-d');
        $supplierId = $request->supplier_id;
        $paymentStatus = $request->payment_status;

        $query = PurchaseOrder::with('supplier')
            ->whereDate('order_date', '>=', $startDate)
            ->whereDate('order_date', '<=', $endDate);

        if ($supplierId) {
            $query->where('supplier_id', $supplierId);
        }

        if ($paymentStatus) {
            $query->where('payment_status', $paymentStatus);
        }

        $orders = $query->orderBy('order_date')->get();

        $totalAmount = $orders->sum('total');
        $totalPaid = $orders->sum('paid_amount');
        $totalRemaining = $orders->sum('remaining_amount');

        if ($request->export === 'excel') {
            $headers = ['Tanggal', 'No PO', 'Supplier', 'Status Bayar', 'Total', 'Terbayar', 'Sisa', 'Tgl Bayar'];
            $rows = [];
            foreach ($orders as $o) {
                $rows[] = [
                    $o->order_date->format('d/m/Y'),
                    $o->code,
                    $o->supplier->name ?? '-',
                    $o->payment_status === 'paid' ? 'Lunas' : ($o->payment_status === 'partial' ? 'Partial' : 'Belum'),
                    $o->total,
                    $o->paid_amount,
                    $o->remaining_amount,
                    $o->paid_at ? $o->paid_at->format('d/m/Y H:i') : '-',
                ];
            }
            $rows[] = ['TOTAL', '', '', '', $totalAmount, $totalPaid, $totalRemaining, ''];
            return $this->exportToExcel($rows, $headers, "laporan_pembayaran_po_{$startDate}_{$endDate}");
        }

        if ($request->export === 'csv') {
            $csvHeaders = ['Tanggal', 'No PO', 'Supplier', 'Status Bayar', 'Total', 'Terbayar', 'Sisa', 'Tgl Bayar'];
            $rows = [];
            foreach ($orders as $o) {
                $rows[] = [
                    $o->order_date->format('d/m/Y'),
                    $o->code,
                    $o->supplier->name ?? '-',
                    $o->payment_status === 'paid' ? 'Lunas' : ($o->payment_status === 'partial' ? 'Partial' : 'Belum'),
                    $o->total,
                    $o->paid_amount,
                    $o->remaining_amount,
                    $o->paid_at ? $o->paid_at->format('d/m/Y H:i') : '-',
                ];
            }
            $rows[] = ['TOTAL', '', '', '', $totalAmount, $totalPaid, $totalRemaining, ''];
            return $this->exportCsv($csvHeaders, $rows, "laporan_pembayaran_po_{$startDate}_{$endDate}");
        }

        $suppliers = Supplier::orderBy('name')->get();

        return view('reports.purchase-payments', compact('orders', 'suppliers', 'startDate', 'endDate', 'supplierId', 'paymentStatus', 'totalAmount', 'totalPaid', 'totalRemaining'));
    }

    public function purchasePaymentsPrint(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->format('Y-m-d');
        $supplierId = $request->supplier_id;
        $paymentStatus = $request->payment_status;

        $query = PurchaseOrder::with('supplier')
            ->whereDate('order_date', '>=', $startDate)
            ->whereDate('order_date', '<=', $endDate);

        if ($supplierId) {
            $query->where('supplier_id', $supplierId);
        }

        if ($paymentStatus) {
            $query->where('payment_status', $paymentStatus);
        }

        $orders = $query->orderBy('order_date')->get();

        $totalAmount = $orders->sum('total');
        $totalPaid = $orders->sum('paid_amount');
        $totalRemaining = $orders->sum('remaining_amount');

        $settings = CompanySetting::instance();

        return view('reports.purchase-payments-print', compact('orders', 'settings', 'startDate', 'endDate', 'totalAmount', 'totalPaid', 'totalRemaining'));
    }

    public function expenses(Request $request)
    {
        [$dateFrom, $dateTo] = $this->getDateRange($request);

        $query = Expense::with('expenseCategory', 'user')
            ->whereDate('expense_date', '>=', $dateFrom)
            ->whereDate('expense_date', '<=', $dateTo);

        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $expenses = $query->orderBy('expense_date', 'desc')->paginate(20);

        $summary = Expense::whereDate('expense_date', '>=', $dateFrom)
            ->whereDate('expense_date', '<=', $dateTo)
            ->when($request->filled('category_id'), fn($q) => $q->where('expense_category_id', $request->category_id))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->selectRaw('COUNT(*) as total_count')
            ->selectRaw('COALESCE(SUM(amount), 0) as total_amount')
            ->first();

        $categoryBreakdown = ExpenseCategory::withCount(['expenses' => function ($q) use ($dateFrom, $dateTo) {
            $q->whereDate('expense_date', '>=', $dateFrom)
                ->whereDate('expense_date', '<=', $dateTo);
        }])->get();

        $categories = ExpenseCategory::orderBy('name')->get();

        if ($request->export === 'excel') {
            $allExpenses = Expense::with('expenseCategory', 'user')
                ->whereDate('expense_date', '>=', $dateFrom)
                ->whereDate('expense_date', '<=', $dateTo)
                ->when($request->filled('category_id'), fn($q) => $q->where('expense_category_id', $request->category_id))
                ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
                ->orderBy('expense_date')
                ->get();
            $headers = ['Tanggal', 'Kode', 'Kategori', 'Deskripsi', 'Jumlah', 'Status', 'Dibuat Oleh'];
            $rows = [];
            foreach ($allExpenses as $e) {
                $status = $e->status === 'approved' ? 'Disetujui' : ($e->status === 'pending' ? 'Pending' : 'Ditolak');
                $rows[] = [
                    $e->expense_date->format('d/m/Y'),
                    $e->code,
                    $e->expenseCategory->name ?? '-',
                    $e->description ?? '-',
                    $e->amount,
                    $status,
                    $e->user->name ?? '-',
                ];
            }
            return $this->exportToExcel($rows, $headers, "laporan_pengeluaran_{$dateFrom}_{$dateTo}");
        }

        return view('reports.expenses', compact('expenses', 'summary', 'dateFrom', 'dateTo', 'categories', 'categoryBreakdown'));
    }

    public function expensesPrint(Request $request)
    {
        [$dateFrom, $dateTo] = $this->getDateRange($request);

        $query = Expense::with('expenseCategory', 'user')
            ->whereDate('expense_date', '>=', $dateFrom)
            ->whereDate('expense_date', '<=', $dateTo);

        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $expenses = $query->orderBy('expense_date')->get();

        $summary = Expense::whereDate('expense_date', '>=', $dateFrom)
            ->whereDate('expense_date', '<=', $dateTo)
            ->when($request->filled('category_id'), fn($q) => $q->where('expense_category_id', $request->category_id))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->selectRaw('COUNT(*) as total_count')
            ->selectRaw('COALESCE(SUM(amount), 0) as total_amount')
            ->first();

        $categoryBreakdown = ExpenseCategory::withCount(['expenses' => function ($q) use ($dateFrom, $dateTo) {
            $q->whereDate('expense_date', '>=', $dateFrom)
                ->whereDate('expense_date', '<=', $dateTo);
        }])->get();

        $settings = CompanySetting::instance();

        return view('reports.expenses_print', compact('expenses', 'summary', 'dateFrom', 'dateTo', 'settings', 'categoryBreakdown'));
    }

    public function cashFlow(Request $request)
    {
        [$dateFrom, $dateTo] = $this->getDateRange($request);

        // Daily cash flow data
        $dailySales = Sale::where('status', 'completed')
            ->whereDate('sale_date', '>=', $dateFrom)
            ->whereDate('sale_date', '<=', $dateTo)
            ->select(
                DB::raw('DATE(sale_date) as date'),
                DB::raw('COALESCE(SUM(total), 0) as total_sales'),
                DB::raw('COUNT(*) as transaction_count')
            )
            ->groupBy(DB::raw('DATE(sale_date)'))
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $dailyExpenses = Expense::where('status', 'approved')
            ->whereDate('expense_date', '>=', $dateFrom)
            ->whereDate('expense_date', '<=', $dateTo)
            ->select(
                DB::raw('DATE(expense_date) as date'),
                DB::raw('COALESCE(SUM(amount), 0) as total_expenses'),
                DB::raw('COUNT(*) as expense_count')
            )
            ->groupBy(DB::raw('DATE(expense_date)'))
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        // Payment method breakdown
        $paymentBreakdown = Sale::where('status', 'completed')
            ->whereDate('sale_date', '>=', $dateFrom)
            ->whereDate('sale_date', '<=', $dateTo)
            ->select('payment_method', DB::raw('COALESCE(SUM(total), 0) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('payment_method')
            ->get();

        // Generate daily cash flow table
        $cashFlow = [];
        $period = Carbon::parse($dateFrom);
        $end = Carbon::parse($dateTo);
        $grandSales = 0;
        $grandExpenses = 0;
        $grandNet = 0;

        while ($period->lte($end)) {
            $dateStr = $period->format('Y-m-d');
            $daySale = $dailySales->get($dateStr);
            $dayExpense = $dailyExpenses->get($dateStr);

            $sales = (float) ($daySale->total_sales ?? 0);
            $expenses = (float) ($dayExpense->total_expenses ?? 0);
            $net = $sales - $expenses;

            $cashFlow[] = [
                'date' => $period->format('d/m/Y'),
                'sales' => $sales,
                'expenses' => $expenses,
                'net' => $net,
                'tx_count' => $daySale->transaction_count ?? 0,
                'exp_count' => $dayExpense->expense_count ?? 0,
            ];

            $grandSales += $sales;
            $grandExpenses += $expenses;
            $grandNet += $net;
            $period->addDay();
        }

        // Expense category breakdown
        $expenseByCategory = Expense::where('status', 'approved')
            ->whereDate('expense_date', '>=', $dateFrom)
            ->whereDate('expense_date', '<=', $dateTo)
            ->select('expense_category_id', DB::raw('COALESCE(SUM(amount), 0) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('expense_category_id')
            ->with('expenseCategory')
            ->get();

        // Chart data
        $chartDates = [];
        $chartSales = [];
        $chartExpenses = [];
        $chartNet = [];
        foreach ($cashFlow as $day) {
            $chartDates[] = $day['date'];
            $chartSales[] = $day['sales'];
            $chartExpenses[] = $day['expenses'];
            $chartNet[] = $day['net'];
        }

        if ($request->export === 'excel') {
            $headers = ['Tanggal', 'Penjualan', 'Pengeluaran', 'Arus Kas Bersih', 'Transaksi', 'Biaya'];
            $rows = $cashFlow;
            $rows[] = ['TOTAL', $grandSales, $grandExpenses, $grandNet, '', ''];
            return $this->exportToExcel($rows, $headers, "laporan_arus_kas_{$dateFrom}_{$dateTo}");
        }

        $settings = CompanySetting::instance();

        return view('reports.cash-flow', compact(
            'cashFlow', 'grandSales', 'grandExpenses', 'grandNet',
            'dateFrom', 'dateTo', 'paymentBreakdown',
            'expenseByCategory',
            'chartDates', 'chartSales', 'chartExpenses', 'chartNet'
        ));
    }

    public function cashFlowPrint(Request $request)
    {
        [$dateFrom, $dateTo] = $this->getDateRange($request);

        $dailySales = Sale::where('status', 'completed')
            ->whereDate('sale_date', '>=', $dateFrom)
            ->whereDate('sale_date', '<=', $dateTo)
            ->select(
                DB::raw('DATE(sale_date) as date'),
                DB::raw('COALESCE(SUM(total), 0) as total_sales')
            )
            ->groupBy(DB::raw('DATE(sale_date)'))
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $dailyExpenses = Expense::where('status', 'approved')
            ->whereDate('expense_date', '>=', $dateFrom)
            ->whereDate('expense_date', '<=', $dateTo)
            ->select(
                DB::raw('DATE(expense_date) as date'),
                DB::raw('COALESCE(SUM(amount), 0) as total_expenses')
            )
            ->groupBy(DB::raw('DATE(expense_date)'))
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $cashFlow = [];
        $period = Carbon::parse($dateFrom);
        $end = Carbon::parse($dateTo);
        $grandSales = 0;
        $grandExpenses = 0;
        $grandNet = 0;

        while ($period->lte($end)) {
            $dateStr = $period->format('Y-m-d');
            $sales = (float) (($dailySales->get($dateStr)?->total_sales) ?? 0);
            $expenses = (float) (($dailyExpenses->get($dateStr)?->total_expenses) ?? 0);
            $net = $sales - $expenses;
            $cashFlow[] = [
                'date' => $period->format('d/m/Y'),
                'sales' => $sales,
                'expenses' => $expenses,
                'net' => $net,
            ];
            $grandSales += $sales;
            $grandExpenses += $expenses;
            $grandNet += $net;
            $period->addDay();
        }

        $settings = CompanySetting::instance();

        return view('reports.cash-flow-print', compact(
            'cashFlow', 'grandSales', 'grandExpenses', 'grandNet',
            'dateFrom', 'dateTo', 'settings'
        ));
    }

    /**
     * Get date range from request, defaulting to current month.
     */
    private function getDateRange(Request $request): array
    {
        return [
            $request->date_from ?? Carbon::now()->startOfMonth()->format('Y-m-d'),
            $request->date_to ?? Carbon::now()->format('Y-m-d'),
        ];
    }

    /**
     * Export data as CSV.
     */
    private function exportCsv(array $headers, array $rows, string $filename): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $filename = $filename . '.csv';
        $responseHeaders = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($headers, $rows) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);
            foreach ($rows as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $responseHeaders);
    }

    /**
     * Get profit & loss data for a given period.
     */
    private function getProfitData(string $dateFrom, string $dateTo): array
    {
        $totalRevenue = Sale::where('status', 'completed')
            ->whereDate('sale_date', '>=', $dateFrom)
            ->whereDate('sale_date', '<=', $dateTo)
            ->sum('total');

        $productSales = Sale::where('status', 'completed')
            ->whereDate('sale_date', '>=', $dateFrom)
            ->whereDate('sale_date', '<=', $dateTo)
            ->sum('subtotal');

        $totalDiscount = Sale::where('status', 'completed')
            ->whereDate('sale_date', '>=', $dateFrom)
            ->whereDate('sale_date', '<=', $dateTo)
            ->sum('discount_amount');

        $totalCOGS = SaleItem::whereHas('sale', function ($q) use ($dateFrom, $dateTo) {
                $q->where('status', 'completed')
                    ->whereDate('sale_date', '>=', $dateFrom)
                    ->whereDate('sale_date', '<=', $dateTo);
            })
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->sum(DB::raw('sale_items.quantity * products.cost_price'));

        $totalExpenses = Expense::where('status', 'approved')
            ->whereDate('expense_date', '>=', $dateFrom)
            ->whereDate('expense_date', '<=', $dateTo)
            ->sum('amount');

        $grossProfit = $totalRevenue - $totalCOGS;
        $netProfit = $grossProfit - $totalExpenses;
        $margin = $totalRevenue > 0 ? ($netProfit / $totalRevenue) * 100 : 0;

        $stockAdjustment = Expense::where('status', 'approved')
            ->whereHas('expenseCategory', fn($q) => $q->where('name', 'Selisih Stok'))
            ->whereDate('expense_date', '>=', $dateFrom)
            ->whereDate('expense_date', '<=', $dateTo)
            ->sum('amount');

        return compact(
            'totalRevenue', 'totalCOGS', 'totalExpenses',
            'grossProfit', 'netProfit', 'margin',
            'productSales', 'totalDiscount', 'stockAdjustment'
        );
    }
}
