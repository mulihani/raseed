<?php

namespace App\Http\Controllers;

use App\Http\Requests\InkItemRequest;
use App\Models\InkItem;
use App\Services\AuditService;
use Illuminate\Http\Request;

class InkItemController extends Controller
{
    public function index(Request $request) { $query = InkItem::query(); if ($request->filled('ink_item_id')) { $query->whereKey($request->integer('ink_item_id')); } if ($request->status === 'active') { $query->where('is_active', true); } if ($request->status === 'inactive') { $query->where('is_active', false); } return view('crud.index', ['title' => __('messages.ink_items'), 'route' => 'ink-items', 'columns' => ['ink_code', 'manufacturer', 'color', 'is_active'], 'rows' => $query->latest()->paginate(15)->withQueryString(), 'inkOptions' => InkItem::orderBy('ink_code')->get(), 'selectedInk' => $request->filled('ink_item_id') ? InkItem::find($request->integer('ink_item_id')) : null, 'statusFilter' => $request->query('status', 'all'), 'showInkMovementLink' => true]); }
    public function create() { return view('crud.form', ['title' => __('messages.new_ink_item'), 'route' => 'ink-items', 'fields' => $this->fields()]); }
    public function store(InkItemRequest $request, AuditService $audit) { $data = $request->validated(); $data['is_active'] = $request->boolean('is_active'); $row = InkItem::create($data); $audit->log('create', $row, null, $row->toArray()); return redirect()->route('ink-items.index')->with('success', __('messages.saved')); }
    public function edit(InkItem $inkItem) { return view('crud.form', ['title' => __('messages.edit_ink_item'), 'route' => 'ink-items', 'row' => $inkItem, 'fields' => $this->fields()]); }
    public function update(InkItemRequest $request, InkItem $inkItem, AuditService $audit) { $old = $inkItem->toArray(); $data = $request->validated(); $data['is_active'] = $request->boolean('is_active'); $inkItem->update($data); $audit->log('update', $inkItem, $old, $inkItem->toArray()); return redirect()->route('ink-items.index')->with('success', __('messages.saved')); }
    public function destroy(InkItem $inkItem, AuditService $audit)
    {
        $result = $this->deleteOrDeactivateInk($inkItem, $audit);

        return back()->with('success', $result === 'deactivated' ? __('messages.linked_ink_deactivated') : __('messages.deleted'));
    }

    public function bulkDestroy(Request $request, AuditService $audit)
    {
        $data = $request->validate([
            'ink_item_ids' => ['required', 'array', 'min:1'],
            'ink_item_ids.*' => ['integer', 'exists:ink_items,id'],
        ]);

        $deleted = 0;
        $deactivated = 0;

        InkItem::whereIn('id', $data['ink_item_ids'])->get()->each(function (InkItem $inkItem) use ($audit, &$deleted, &$deactivated) {
            $result = $this->deleteOrDeactivateInk($inkItem, $audit);

            if ($result === 'deactivated') {
                $deactivated++;
            } else {
                $deleted++;
            }
        });

        return back()->with('success', __('messages.bulk_ink_delete_summary', [
            'deleted' => $deleted,
            'deactivated' => $deactivated,
        ]));
    }

    private function deleteOrDeactivateInk(InkItem $inkItem, AuditService $audit): string
    {
        $old = $inkItem->toArray();

        if ($inkItem->hasInventoryHistory()) {
            if ($inkItem->is_active) {
                $inkItem->update(['is_active' => false]);
                $audit->log('deactivate_linked_ink', $inkItem, $old, $inkItem->toArray());
            }

            return 'deactivated';
        }

        $inkItem->clearZeroWarehouseStocks();
        $inkItem->forceDelete();
        $audit->log('delete', $inkItem, $old, null);

        return 'deleted';
    }

    private function fields(): array { return ['ink_code' => 'text', 'manufacturer' => 'text', 'color' => 'text', 'minimum_stock_alert' => 'number', 'notes' => 'textarea', 'is_active' => 'checkbox']; }
}
