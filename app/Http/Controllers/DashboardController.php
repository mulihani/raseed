<?php

namespace App\Http\Controllers;

use App\Models\InkItem;
use App\Models\StockIssue;
use App\Models\StockSupply;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stockTotals = InkItem::query()
            ->where('ink_items.is_active', true)
            ->leftJoin('warehouse_ink_stocks', 'ink_items.id', '=', 'warehouse_ink_stocks.ink_item_id')
            ->select(
                'ink_items.id',
                'ink_items.minimum_stock_alert',
                DB::raw('coalesce(sum(warehouse_ink_stocks.quantity), 0) as total_quantity')
            )
            ->groupBy('ink_items.id', 'ink_items.minimum_stock_alert')
            ->get();

        $issuedInks = DB::table('stock_issue_items')
            ->select(
                'ink_item_id',
                DB::raw('count(*) as issue_count'),
                DB::raw('sum(quantity) as issued_quantity')
            )
            ->groupBy('ink_item_id');

        $remainingInks = DB::table('warehouse_ink_stocks')
            ->select('ink_item_id', DB::raw('sum(quantity) as remaining_quantity'))
            ->groupBy('ink_item_id');

        return view('dashboard', [
            'totalInkItems' => InkItem::count(),
            'totalWarehouses' => Warehouse::count(),
            'currentStock' => $stockTotals->sum('total_quantity'),
            'expiredStocksCount' => $stockTotals
                ->filter(fn ($row) => (int) $row->total_quantity < 1)
                ->count(),
            'lowStocksCount' => $stockTotals
                ->filter(fn ($row) => (int) $row->total_quantity > 0 && (int) $row->total_quantity <= (int) $row->minimum_stock_alert)
                ->count(),
            'issueSearchOptions' => StockIssue::query()
                ->with('department')
                ->latest()
                ->limit(200)
                ->get(['id', 'department_id', 'request_number', 'issue_date']),
            'inkSearchOptions' => InkItem::orderBy('ink_code')->get(),
            'topIssuedInks' => InkItem::query()
                ->joinSub($issuedInks, 'issued_inks', function ($join) {
                    $join->on('ink_items.id', '=', 'issued_inks.ink_item_id');
                })
                ->leftJoinSub($remainingInks, 'remaining_inks', function ($join) {
                    $join->on('ink_items.id', '=', 'remaining_inks.ink_item_id');
                })
                ->select(
                    'ink_items.id',
                    'ink_items.ink_code',
                    'ink_items.manufacturer',
                    'issued_inks.issue_count',
                    'issued_inks.issued_quantity',
                    DB::raw('coalesce(remaining_inks.remaining_quantity, 0) as remaining_quantity')
                )
                ->orderByDesc('issue_count')
                ->orderByDesc('issued_quantity')
                ->limit(10)
                ->get(),
            'recentSupplies' => StockSupply::with('warehouse', 'user', 'items.inkItem')->latest()->limit(5)->get(),
            'recentIssues' => StockIssue::with('warehouse', 'department', 'user', 'items.inkItem')->latest()->limit(5)->get(),
        ]);
    }
}
