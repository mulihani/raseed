<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockSupplyRequest;
use App\Models\InkItem;
use App\Models\StockSupply;
use App\Models\Warehouse;
use App\Services\InventoryService;

class StockSupplyController extends Controller
{
    public function index() { return view('transactions.index', ['title' => __('messages.supplies'), 'rows' => StockSupply::with('warehouse', 'user', 'updatedByUser', 'items.inkItem')->latest()->paginate(15), 'type' => 'supplies']); }
    public function create() { return view('transactions.supply-form', ['warehouses' => Warehouse::orderBy('name_en')->get(), 'inks' => InkItem::where('is_active', true)->orderBy('ink_code')->get()]); }
    public function store(StockSupplyRequest $request, InventoryService $inventory) { $inventory->createSupply($request->validated(), $request->user()->id); return redirect()->route('supplies.index')->with('success', __('messages.saved')); }
    public function edit(StockSupply $supply) { $supply->load('items.inkItem'); return view('transactions.supply-form', ['supply' => $supply, 'warehouses' => Warehouse::orderBy('name_en')->get(), 'inks' => InkItem::where('is_active', true)->orWhereIn('id', $supply->items->pluck('ink_item_id'))->orderBy('ink_code')->get()]); }
    public function update(StockSupplyRequest $request, StockSupply $supply, InventoryService $inventory) { $inventory->updateSupply($supply, $request->validated(), $request->user()->id); return redirect()->route('supplies.index')->with('success', __('messages.saved')); }
    public function destroy(StockSupply $supply, InventoryService $inventory) { $inventory->deleteSupply($supply); return redirect()->route('supplies.index')->with('success', __('messages.deleted')); }
}
