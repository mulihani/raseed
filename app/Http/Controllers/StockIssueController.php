<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockIssueRequest;
use App\Models\Department;
use App\Models\InkItem;
use App\Models\StockIssue;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StockIssueController extends Controller
{
    public function index() { return view('transactions.index', ['title' => __('messages.issues'), 'rows' => StockIssue::with('warehouse', 'department', 'user', 'updatedByUser', 'items.inkItem')->latest()->paginate(15), 'type' => 'issues']); }
    public function create() { return view('transactions.issue-form', ['warehouses' => Warehouse::orderBy('name_en')->get(), 'departments' => Department::orderBy('name_en')->get(), 'inks' => InkItem::where('is_active', true)->orderBy('ink_code')->get()]); }
    public function store(StockIssueRequest $request, InventoryService $inventory) { $inventory->createIssue($request->validated(), $request->user()->id); return redirect()->route('issues.index')->with('success', __('messages.saved')); }
    public function edit(StockIssue $issue) { $issue->load('items.inkItem'); return view('transactions.issue-form', ['issue' => $issue, 'warehouses' => Warehouse::orderBy('name_en')->get(), 'departments' => Department::orderBy('name_en')->get(), 'inks' => InkItem::where('is_active', true)->orWhereIn('id', $issue->items->pluck('ink_item_id'))->orderBy('ink_code')->get()]); }
    public function update(StockIssueRequest $request, StockIssue $issue, InventoryService $inventory) { $inventory->updateIssue($issue, $request->validated(), $request->user()->id); return redirect()->route('issues.index')->with('success', __('messages.saved')); }
    public function destroy(StockIssue $issue, InventoryService $inventory) { $inventory->deleteIssue($issue); return redirect()->route('issues.index')->with('success', __('messages.deleted')); }
    public function quantity(Request $request, InventoryService $inventory)
    {
        $data = $request->validate([
            'warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id')],
            'ink_item_id' => ['required', 'integer', Rule::exists('ink_items', 'id')],
        ]);

        return response()->json([
            'quantity' => $inventory->quantity((int) $data['warehouse_id'], (int) $data['ink_item_id']),
        ]);
    }
}
