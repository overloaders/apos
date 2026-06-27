<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\DailyClosing;
use App\Models\Expense;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\ExpenseCategory;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DailyClosingController extends Controller
{
    public function index(Request $request)
    {
        $query = DailyClosing::with('closer');

        if ($request->filled('date_from')) {
            $query->whereDate('closing_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('closing_date', '<=', $request->date_to);
        }

        $closings = $query->orderBy('closing_date', 'desc')->paginate(20);

        $today = Carbon::today()->format('Y-m-d');
        $isTodayClosed = DailyClosing::isDateClosed($today);

        $pendingClosings = $this->getUnclosedDates();

        return view('finance.closings.index', compact('closings', 'isTodayClosed', 'pendingClosings'));
    }

    public function close(Request $request)
    {
        $request->validate([
            'closing_date' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string',
        ]);

        $date = $request->closing_date;

        if (DailyClosing::isDateClosed($date)) {
            return back()->with('error', "Tanggal {$date} sudah di-closing.");
        }

        DB::beginTransaction();
        try {
            $totalSales = Sale::where('status', 'completed')
                ->whereDate('sale_date', $date)
                ->sum('total');

            $saleCount = Sale::where('status', 'completed')
                ->whereDate('sale_date', $date)
                ->count();

            $totalCOGS = SaleItem::whereHas('sale', function ($q) use ($date) {
                    $q->where('status', 'completed')
                        ->whereDate('sale_date', $date);
                })
                ->join('products', 'sale_items.product_id', '=', 'products.id')
                ->sum(DB::raw('sale_items.quantity * products.cost_price'));

            $totalExpenses = Expense::where('status', 'approved')
                ->whereDate('expense_date', $date)
                ->sum('amount');

            $expenseCount = Expense::where('status', 'approved')
                ->whereDate('expense_date', $date)
                ->count();

            $grossProfit = $totalSales - $totalCOGS;
            $netProfit = $grossProfit - $totalExpenses;

            $paymentBreakdown = Sale::where('status', 'completed')
                ->whereDate('sale_date', $date)
                ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(total) as total'))
                ->groupBy('payment_method')
                ->get()
                ->keyBy('payment_method')
                ->map(fn($item) => [
                    'count' => (int) $item->count,
                    'total' => (float) $item->total,
                ])
                ->toArray();

            $expenseBreakdown = Expense::where('status', 'approved')
                ->whereDate('expense_date', $date)
                ->select('expense_category_id', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount) as total'))
                ->groupBy('expense_category_id')
                ->get()
                ->mapWithKeys(function ($item) {
                    $cat = ExpenseCategory::find($item->expense_category_id);
                    $catName = $cat ? $cat->name : 'Tanpa Kategori';
                    return [$catName => [
                        'count' => (int) $item->count,
                        'total' => (float) $item->total,
                    ]];
                })
                ->toArray();

            DailyClosing::create([
                'closing_date' => $date,
                'total_sales' => $totalSales,
                'total_expenses' => $totalExpenses,
                'total_cogs' => $totalCOGS,
                'gross_profit' => $grossProfit,
                'net_profit' => $netProfit,
                'sale_count' => $saleCount,
                'expense_count' => $expenseCount,
                'payment_breakdown' => $paymentBreakdown,
                'expense_breakdown' => $expenseBreakdown,
                'status' => 'closed',
                'closed_by' => auth()->id(),
                'closed_at' => now(),
                'notes' => $request->notes,
            ]);

            DB::commit();

            app(ActivityLogger::class)->log('daily_closing', null, "Closing harian tanggal {$date}");

            return redirect()->route('finance.closings.index')
                ->with('success', "Closing harian tanggal {$date} berhasil.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal melakukan closing: ' . $e->getMessage());
        }
    }

    public function show(DailyClosing $closing)
    {
        $closing->load('closer', 'reopenedBy');
        return view('finance.closings.show', compact('closing'));
    }

    public function reopen(Request $request, DailyClosing $closing)
    {
        if ($closing->status !== 'closed') {
            return back()->with('error', 'Hanya closing dengan status closed yang dapat dibuka kembali.');
        }

        $request->validate([
            'reopen_reason' => 'required|string',
        ]);

        $closing->update([
            'status' => 'reopened',
            'reopened_by' => auth()->id(),
            'reopened_at' => now(),
            'reopen_reason' => $request->reopen_reason,
        ]);

        app(ActivityLogger::class)->log('daily_closing_reopen', $closing, "Membuka kembali closing tanggal {$closing->closing_date}: {$request->reopen_reason}");

        return redirect()->route('finance.closings.index')
            ->with('success', "Closing tanggal {$closing->closing_date} berhasil dibuka kembali.");
    }

    private function getUnclosedDates(): array
    {
        $closedDates = DailyClosing::where('status', 'closed')
            ->pluck('closing_date')
            ->map(fn($d) => $d->format('Y-m-d'))
            ->toArray();

        $dates = [];
        $start = Carbon::parse(array_reduce($closedDates, function ($carry, $d) {
            return $carry === null || $d < $carry ? $d : $carry;
        }, Carbon::today()->subDays(30)->format('Y-m-d')));

        $end = Carbon::today();

        while ($start->lte($end)) {
            $dateStr = $start->format('Y-m-d');
            if (!in_array($dateStr, $closedDates)) {
                $hasTransactions = Sale::whereDate('sale_date', $dateStr)->exists()
                    || Expense::whereDate('expense_date', $dateStr)->exists();
                if ($hasTransactions) {
                    $dates[] = $dateStr;
                }
            }
            $start->addDay();
        }

        return $dates;
    }
}
