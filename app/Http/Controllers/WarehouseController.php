<?php

namespace App\Http\Controllers;

use App\Http\Requests\WarehouseRequest;
use App\Models\Warehouse;
use App\Services\AuditService;

class WarehouseController extends Controller
{
    public function index() { return view('crud.index', ['title' => __('messages.warehouses'), 'route' => 'warehouses', 'columns' => ['name_ar', 'name_en', 'location', 'stock_quantity'], 'rows' => Warehouse::withSum('stocks as stock_quantity', 'quantity')->latest()->paginate(15)]); }
    public function create() { return view('crud.form', ['title' => __('messages.new_warehouse'), 'route' => 'warehouses', 'fields' => $this->fields()]); }
    public function store(WarehouseRequest $request, AuditService $audit) { $row = Warehouse::create($request->validated()); $audit->log('create', $row, null, $row->toArray()); return redirect()->route('warehouses.index')->with('success', __('messages.saved')); }
    public function edit(Warehouse $warehouse) { return view('crud.form', ['title' => __('messages.edit_warehouse'), 'route' => 'warehouses', 'row' => $warehouse, 'fields' => $this->fields()]); }
    public function update(WarehouseRequest $request, Warehouse $warehouse, AuditService $audit) { $old = $warehouse->toArray(); $warehouse->update($request->validated()); $audit->log('update', $warehouse, $old, $warehouse->toArray()); return redirect()->route('warehouses.index')->with('success', __('messages.saved')); }
    public function destroy(Warehouse $warehouse, AuditService $audit) { $old = $warehouse->toArray(); $warehouse->delete(); $audit->log('delete', $warehouse, $old, null); return back()->with('success', __('messages.deleted')); }
    private function fields(): array { return ['name_ar' => 'text', 'name_en' => 'text', 'location' => 'text', 'notes' => 'textarea']; }
}
