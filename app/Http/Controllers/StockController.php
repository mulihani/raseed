<?php

namespace App\Http\Controllers;

use App\Models\InkItem;
use App\Models\Warehouse;
use App\Services\AuditService;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;

class StockController extends Controller
{
    public function index(Request $request)
    {
        [$warehouse, $warehouses] = $this->selectedWarehouse($request);
        $rows = $this->stockRows($warehouse->id);

        return view('stock.index', [
            'rows' => $rows,
            'warehouse' => $warehouse,
            'warehouses' => $warehouses,
            'isSuperAdmin' => request()->user()->hasRole('Super Admin'),
        ]);
    }

    public function inkCatalog(Request $request)
    {
        $rows = InkItem::query()
            ->leftJoin('warehouse_ink_stocks', 'ink_items.id', '=', 'warehouse_ink_stocks.ink_item_id')
            ->select('ink_items.*', DB::raw('coalesce(sum(warehouse_ink_stocks.quantity), 0) as available_quantity'))
            ->when($request->filled('ink_item_id'), fn ($q) => $q->where('ink_items.id', $request->integer('ink_item_id')))
            ->groupBy('ink_items.id')
            ->orderBy('ink_items.ink_code')
            ->paginate(15)
            ->withQueryString();

        return view('stock.ink-catalog', [
            'rows' => $rows,
            'isSuperAdmin' => request()->user()->hasRole('Super Admin'),
            'inkOptions' => InkItem::orderBy('ink_code')->get(),
            'selectedInk' => $request->filled('ink_item_id') ? InkItem::find($request->integer('ink_item_id')) : null,
        ]);
    }

    public function inkCatalogPdf(Request $request)
    {
        $rows = InkItem::query()
            ->leftJoin('warehouse_ink_stocks', 'ink_items.id', '=', 'warehouse_ink_stocks.ink_item_id')
            ->select('ink_items.*', DB::raw('coalesce(sum(warehouse_ink_stocks.quantity), 0) as available_quantity'))
            ->when($request->filled('ink_item_id'), fn ($q) => $q->where('ink_items.id', $request->integer('ink_item_id')))
            ->groupBy('ink_items.id')
            ->orderBy('ink_items.ink_code')
            ->get();

        return $this->downloadPdf('stock.pdf.ink-catalog', compact('rows'), 'ink-catalog.pdf');
    }

    public function warehouseStockPdf(Request $request)
    {
        [$warehouse] = $this->selectedWarehouse($request);
        $rows = $this->stockRowsQuery($warehouse->id)->get();

        return $this->downloadPdf('stock.pdf.warehouse-stock', compact('rows', 'warehouse'), 'warehouse-stock-'.$warehouse->id.'.pdf');
    }

    public function lowAlerts(Request $request, InventoryService $inventory)
    {
        $warehouses = Warehouse::orderBy('name_en')->orderBy('name_ar')->get();
        $allRows = $inventory->balances()
            ->filter(fn ($row) => $row->quantity <= $row->ink_item->minimum_stock_alert)
            ->when($request->warehouse_id, fn ($rows) => $rows->where('warehouse.id', (int) $request->warehouse_id))
            ->when($request->status === 'expired', fn ($rows) => $rows->filter(fn ($row) => $row->quantity === 0))
            ->when($request->status === 'low', fn ($rows) => $rows->filter(fn ($row) => $row->quantity > 0))
            ->sortBy('quantity')
            ->values();

        if ($request->boolean('pdf')) {
            $rows = $allRows;

            return $this->downloadPdf('stock.pdf.low-alerts', compact('rows'), 'stock-alerts.pdf');
        }

        $rows = $this->paginateCollection($allRows, $request);

        return view('stock.low-alerts', compact('rows', 'warehouses'));
    }

    public function create(Request $request)
    {
        $this->authorizeSuperAdmin($request);

        return view('stock.create', ['warehouse' => $this->defaultWarehouse()]);
    }

    public function store(Request $request, InventoryService $inventory)
    {
        $this->authorizeSuperAdmin($request);

        $data = $request->validate([
            'supply_date' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.ink_code' => ['required', 'string', 'max:255'],
            'items.*.manufacturer' => ['nullable', 'string', 'max:255'],
            'items.*.color' => ['nullable', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $inventory->createSupply([
            'warehouse_id' => $this->defaultWarehouse()->id,
            'supply_date' => $data['supply_date'],
            'notes' => __('messages.stock_entry'),
            'items' => collect($data['items'])->map(fn ($item) => [
                'ink_code' => $item['ink_code'],
                'manufacturer' => $item['manufacturer'] ?? null,
                'color' => $item['color'] ?? null,
                'quantity' => $item['quantity'],
            ])->all(),
        ], $request->user()->id);

        return redirect()->route('stock.index')->with('success', __('messages.saved'));
    }

    public function edit(Request $request, InkItem $stock)
    {
        $this->authorizeSuperAdmin($request);

        return view('stock.edit', ['ink' => $stock]);
    }

    public function update(Request $request, InkItem $stock, AuditService $audit)
    {
        $this->authorizeSuperAdmin($request);

        $data = $request->validate([
            'ink_code' => ['required', 'string', 'max:255', Rule::unique('ink_items', 'ink_code')->ignore($stock->id)],
            'manufacturer' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:255'],
        ]);

        $old = $stock->toArray();
        $stock->update($data);
        $audit->log('stock_ink_update', $stock, $old, $stock->toArray());

        return redirect()->route('stock.index')->with('success', __('messages.saved'));
    }

    public function destroy(Request $request, InkItem $stock, AuditService $audit)
    {
        $this->authorizeSuperAdmin($request);

        $old = $stock->toArray();

        if ($stock->hasInventoryHistory()) {
            if ($stock->is_active) {
                $stock->update(['is_active' => false]);
                $audit->log('stock_ink_deactivate_linked', $stock, $old, $stock->toArray());
            }

            return redirect()->route('stock.index')->with('success', __('messages.linked_ink_deactivated'));
        }

        $stock->clearWarehouseStocks();
        $stock->delete();
        $audit->log('stock_ink_delete', $stock, $old, null);

        return redirect()->route('stock.index')->with('success', __('messages.deleted'));
    }

    private function stockRows(int $warehouseId)
    {
        return $this->stockRowsQuery($warehouseId)
            ->paginate(15)
            ->withQueryString();
    }

    private function stockRowsQuery(int $warehouseId)
    {
        $supplies = DB::table('stock_supply_items')
            ->join('stock_supplies', 'stock_supply_items.stock_supply_id', '=', 'stock_supplies.id')
            ->where('stock_supplies.warehouse_id', $warehouseId)
            ->select(
                'stock_supply_items.ink_item_id',
                DB::raw('sum(stock_supply_items.quantity) as total_supplied'),
                DB::raw('max(stock_supplies.supply_date) as last_supply_date')
            )
            ->groupBy('stock_supply_items.ink_item_id');

        $issues = DB::table('stock_issue_items')
            ->join('stock_issues', 'stock_issue_items.stock_issue_id', '=', 'stock_issues.id')
            ->where('stock_issues.warehouse_id', $warehouseId)
            ->select('stock_issue_items.ink_item_id', DB::raw('sum(stock_issue_items.quantity) as total_issued'))
            ->groupBy('stock_issue_items.ink_item_id');

        return InkItem::query()
            ->join('warehouse_ink_stocks', function ($join) use ($warehouseId) {
                $join->on('ink_items.id', '=', 'warehouse_ink_stocks.ink_item_id')
                    ->where('warehouse_ink_stocks.warehouse_id', $warehouseId)
                    ->where('warehouse_ink_stocks.quantity', '>', 0);
            })
            ->leftJoinSub($supplies, 'supplies_summary', 'ink_items.id', '=', 'supplies_summary.ink_item_id')
            ->leftJoinSub($issues, 'issues_summary', 'ink_items.id', '=', 'issues_summary.ink_item_id')
            ->select(
                'ink_items.*',
                'supplies_summary.last_supply_date',
                DB::raw('coalesce(supplies_summary.total_supplied, 0) as total_supplied'),
                DB::raw('coalesce(issues_summary.total_issued, 0) as total_issued'),
                DB::raw('coalesce(warehouse_ink_stocks.quantity, 0) as available_quantity')
            )
            ->orderBy('ink_items.ink_code');
    }

    private function selectedWarehouse(Request $request): array
    {
        $defaultWarehouse = $this->defaultWarehouse();
        $warehouses = Warehouse::orderBy('name_en')->orderBy('name_ar')->get();
        $warehouse = $warehouses->firstWhere('id', (int) $request->query('warehouse_id')) ?? $defaultWarehouse;

        return [$warehouse, $warehouses];
    }

    private function defaultWarehouse(): Warehouse
    {
        return Warehouse::orderBy('name_en')->orderBy('name_ar')->first()
            ?? abort(404, 'No warehouse is available.');
    }
    private function authorizeSuperAdmin(Request $request): void
    {
        abort_unless($request->user()->hasRole('Super Admin'), 403);
    }

    private function paginateCollection($rows, Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage();

        return new LengthAwarePaginator(
            $rows->forPage($page, $perPage)->values(),
            $rows->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );
    }

    private function downloadPdf(string $view, array $data, string $filename)
    {
        $tempDir = storage_path('app/mpdf');
        File::ensureDirectoryExists($tempDir);

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'tempDir' => $tempDir,
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
        ]);

        $mpdf->SetDirectionality(app()->getLocale() === 'ar' ? 'rtl' : 'ltr');
        $mpdf->WriteHTML(view($view, $data)->render());

        return response($mpdf->Output($filename, Destination::STRING_RETURN), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
