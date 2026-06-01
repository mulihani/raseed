<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\InkItem;
use App\Models\StockIssue;
use App\Models\StockIssueItem;
use App\Models\StockSupplyItem;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;

class ReportController extends Controller
{
    public function inventory(Request $request, InventoryService $inventory)
    {
        $allRows = $inventory->balances()
            ->filter(fn ($row) => $row->quantity > 0)
            ->values();

        if ($request->boolean('pdf')) {
            $rows = $allRows;

            return $this->downloadPdf('reports.pdf.inventory', compact('rows'), 'inventory-report.pdf');
        }

        $rows = $this->paginateCollection($allRows, $request);

        return view('reports.inventory', compact('rows'));
    }

    public function consumption(Request $request)
    {
        $rows = StockIssueItem::query()
            ->select('ink_item_id', DB::raw('sum(quantity) as total_quantity'))
            ->with('inkItem')
            ->whereHas('issue', fn ($q) => $q
                ->when($request->department_id, fn ($q) => $q->where('department_id', $request->department_id))
                ->when($request->warehouse_id, fn ($q) => $q->where('warehouse_id', $request->warehouse_id))
                ->when($request->from, fn ($q) => $q->whereDate('issue_date', '>=', $request->from))
                ->when($request->to, fn ($q) => $q->whereDate('issue_date', '<=', $request->to)))
            ->groupBy('ink_item_id')
            ->orderByDesc('total_quantity')
            ->get();

        $filters = ['departments' => Department::all(), 'warehouses' => Warehouse::all()];
        if ($request->boolean('pdf')) {
            return $this->downloadPdf('reports.pdf.consumption', compact('rows'), 'consumption-report.pdf');
        }

        return view('reports.consumption', compact('rows', 'filters'));
    }

    public function inkMovement(Request $request)
    {
        $data = $this->validateInkMovementFilters($request);
        $selectedInk = $this->selectedInkFromFilters($data);
        $filters = $this->inkMovementFilters();

        if (! $selectedInk) {
            $supplies = collect();
            $issues = collect();
            $totals = ['supplied' => 0, 'issued' => 0, 'net' => 0];

            if ($request->boolean('pdf')) {
                return redirect()->route('reports.ink-movement')->with('error', __('messages.select_ink_to_view_movement'));
            }

            return view('reports.ink-movement', compact('supplies', 'issues', 'filters', 'totals', 'selectedInk'));
        }

        $suppliesQuery = $this->inkMovementSuppliesQuery($selectedInk, $data);
        $issuesQuery = $this->inkMovementIssuesQuery($selectedInk, $data);

        $totals = [
            'supplied' => (clone $suppliesQuery)->sum('quantity'),
            'issued' => (clone $issuesQuery)->sum('quantity'),
        ];
        $totals['net'] = $totals['supplied'] - $totals['issued'];

        if ($request->boolean('pdf')) {
            $supplies = $suppliesQuery->get();
            $issues = $issuesQuery->get();

            return $this->downloadPdf('reports.pdf.ink-movement', compact('supplies', 'issues', 'filters', 'totals', 'selectedInk'), 'ink-movement-report.pdf');
        }

        $supplies = $suppliesQuery->paginate(10, ['*'], 'supplies_page')->withQueryString();
        $issues = $issuesQuery->paginate(10, ['*'], 'issues_page')->withQueryString();

        return view('reports.ink-movement', compact('supplies', 'issues', 'filters', 'totals', 'selectedInk'));
    }

    public function inkMovementSuppliesPdf(Request $request)
    {
        $data = $this->validateInkMovementFilters($request);
        $selectedInk = $this->selectedInkFromFilters($data);

        if (! $selectedInk) {
            return redirect()->route('reports.ink-movement')->with('error', __('messages.select_ink_to_view_movement'));
        }

        $supplies = $this->inkMovementSuppliesQuery($selectedInk, $data)->get();

        return $this->downloadPdf('reports.pdf.ink-movement-supplies', compact('supplies', 'selectedInk'), 'ink-movement-supplies-report.pdf');
    }

    public function inkMovementIssuesPdf(Request $request)
    {
        $data = $this->validateInkMovementFilters($request);
        $selectedInk = $this->selectedInkFromFilters($data);

        if (! $selectedInk) {
            return redirect()->route('reports.ink-movement')->with('error', __('messages.select_ink_to_view_movement'));
        }

        $issues = $this->inkMovementIssuesQuery($selectedInk, $data)->get();

        return $this->downloadPdf('reports.pdf.ink-movement-issues', compact('issues', 'selectedInk'), 'ink-movement-issues-report.pdf');
    }

    public function departmentConsumption(Request $request)
    {
        $rows = Department::query()
            ->select('departments.id', 'departments.name_ar', 'departments.name_en', DB::raw('sum(stock_issue_items.quantity) as total_quantity'))
            ->join('stock_issues', 'departments.id', '=', 'stock_issues.department_id')
            ->join('stock_issue_items', 'stock_issues.id', '=', 'stock_issue_items.stock_issue_id')
            ->when($request->from, fn ($q) => $q->whereDate('stock_issues.issue_date', '>=', $request->from))
            ->when($request->to, fn ($q) => $q->whereDate('stock_issues.issue_date', '<=', $request->to))
            ->groupBy('departments.id', 'departments.name_ar', 'departments.name_en')
            ->havingRaw('sum(stock_issue_items.quantity) > 0')
            ->orderByDesc('total_quantity')
            ->get();

        if ($request->boolean('pdf')) {
            return $this->downloadPdf('reports.pdf.department-consumption', compact('rows'), 'department-consumption-report.pdf');
        }

        return view('reports.department-consumption', compact('rows'));
    }

    public function departmentIssues(Request $request)
    {
        $query = StockIssueItem::query()
            ->with(['issue.department', 'issue.warehouse', 'inkItem'])
            ->whereHas('issue', fn ($q) => $q
                ->when($request->department_id, fn ($q) => $q->where('department_id', $request->department_id))
                ->when($request->from, fn ($q) => $q->whereDate('issue_date', '>=', $request->from))
                ->when($request->to, fn ($q) => $q->whereDate('issue_date', '<=', $request->to)))
            ->where('quantity', '>', 0)
            ->orderByDesc(
                StockIssue::select('issue_date')
                    ->whereColumn('stock_issues.id', 'stock_issue_items.stock_issue_id')
                    ->limit(1)
            );

        $filters = ['departments' => Department::orderBy('name_en')->get()];

        if ($request->boolean('pdf')) {
            $rows = $query->get();

            return $this->downloadPdf('reports.pdf.department-issues', compact('rows'), 'department-issues-report.pdf');
        }

        $rows = $query->paginate(15)->withQueryString();

        return view('reports.department-issues', compact('rows', 'filters'));
    }

    private function validateInkMovementFilters(Request $request): array
    {
        return $request->validate([
            'ink_item_id' => ['nullable', 'integer', 'exists:ink_items,id'],
            'warehouse_id' => ['nullable', 'integer', 'exists:warehouses,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'pdf' => ['nullable'],
        ]);
    }

    private function selectedInkFromFilters(array $data): ?InkItem
    {
        return ! empty($data['ink_item_id']) ? InkItem::find($data['ink_item_id']) : null;
    }

    private function inkMovementFilters(): array
    {
        return [
            'inks' => InkItem::orderBy('ink_code')->get(),
            'warehouses' => Warehouse::orderBy('name_en')->get(),
        ];
    }

    private function inkMovementSuppliesQuery(InkItem $ink, array $data)
    {
        return StockSupplyItem::query()
            ->with(['supply.warehouse', 'supply.user', 'inkItem'])
            ->where('ink_item_id', $ink->id)
            ->whereHas('supply', fn ($q) => $q
                ->when($data['warehouse_id'] ?? null, fn ($q, $warehouseId) => $q->where('warehouse_id', $warehouseId))
                ->when($data['from'] ?? null, fn ($q, $from) => $q->whereDate('supply_date', '>=', $from))
                ->when($data['to'] ?? null, fn ($q, $to) => $q->whereDate('supply_date', '<=', $to)))
            ->orderByDesc(
                DB::table('stock_supplies')
                    ->select('supply_date')
                    ->whereColumn('stock_supplies.id', 'stock_supply_items.stock_supply_id')
                    ->limit(1)
            );
    }

    private function inkMovementIssuesQuery(InkItem $ink, array $data)
    {
        return StockIssueItem::query()
            ->with(['issue.warehouse', 'issue.department', 'issue.user', 'inkItem'])
            ->where('ink_item_id', $ink->id)
            ->whereHas('issue', fn ($q) => $q
                ->when($data['warehouse_id'] ?? null, fn ($q, $warehouseId) => $q->where('warehouse_id', $warehouseId))
                ->when($data['from'] ?? null, fn ($q, $from) => $q->whereDate('issue_date', '>=', $from))
                ->when($data['to'] ?? null, fn ($q, $to) => $q->whereDate('issue_date', '<=', $to)))
            ->orderByDesc(
                StockIssue::select('issue_date')
                    ->whereColumn('stock_issues.id', 'stock_issue_items.stock_issue_id')
                    ->limit(1)
            );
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
