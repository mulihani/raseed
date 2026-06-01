<?php

namespace App\Http\Controllers;

use App\Models\InkItem;
use App\Models\StockTransfer;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StockTransferController extends Controller
{
    public function index()
    {
        $rows = StockTransfer::with(['fromWarehouse', 'toWarehouse', 'user', 'updatedByUser', 'items.inkItem'])
            ->latest()
            ->paginate(15);

        return view('transfers.index', compact('rows'));
    }

    public function create()
    {
        return view('transfers.form', [
            'warehouses' => Warehouse::orderBy('name_en')->orderBy('name_ar')->get(),
            'inks' => InkItem::where('is_active', true)->orderBy('ink_code')->get(),
        ]);
    }

    public function store(Request $request, InventoryService $inventory)
    {
        $data = $this->validatedData($request);

        $inventory->transferStock($data, $request->user()->id);

        return redirect()->route('transfers.index')->with('success', __('messages.saved'));
    }

    public function edit(StockTransfer $transfer)
    {
        $transfer->load('items.inkItem');

        return view('transfers.form', [
            'transfer' => $transfer,
            'warehouses' => Warehouse::orderBy('name_en')->orderBy('name_ar')->get(),
            'inks' => InkItem::where('is_active', true)
                ->orWhereIn('id', $transfer->items->pluck('ink_item_id'))
                ->orderBy('ink_code')
                ->get(),
        ]);
    }

    public function update(Request $request, StockTransfer $transfer, InventoryService $inventory)
    {
        $data = $this->validatedData($request, $transfer);

        $inventory->updateTransfer($transfer, $data, $request->user()->id);

        return redirect()->route('transfers.index')->with('success', __('messages.saved'));
    }

    public function destroy(StockTransfer $transfer, InventoryService $inventory)
    {
        $inventory->deleteTransfer($transfer);

        return redirect()->route('transfers.index')->with('success', __('messages.deleted'));
    }

    public function quantity(Request $request, InventoryService $inventory)
    {
        $data = $request->validate([
            'warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id')],
            'ink_item_id' => ['required', 'integer', Rule::exists('ink_items', 'id')],
            'transfer_id' => ['nullable', 'integer', Rule::exists('stock_transfers', 'id')],
        ]);

        $quantity = $inventory->quantity((int) $data['warehouse_id'], (int) $data['ink_item_id']);

        if (! empty($data['transfer_id'])) {
            $transfer = StockTransfer::with('items')->find($data['transfer_id']);

            if ($transfer && (int) $transfer->from_warehouse_id === (int) $data['warehouse_id']) {
                $quantity += (int) $transfer->items
                    ->where('ink_item_id', (int) $data['ink_item_id'])
                    ->sum('quantity');
            }
        }

        return response()->json([
            'quantity' => $quantity,
        ]);
    }

    private function validatedData(Request $request, ?StockTransfer $transfer = null): array
    {
        $allowedExistingIds = $transfer?->items->pluck('ink_item_id')->map(fn ($id) => (int) $id)->all() ?? [];

        return $request->validate([
            'from_warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id')],
            'to_warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id'), 'different:from_warehouse_id'],
            'transfer_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.ink_item_id' => [
                'required',
                'integer',
                Rule::exists('ink_items', 'id')->where(function ($query) use ($allowedExistingIds) {
                    $query->where('is_active', true);

                    if ($allowedExistingIds !== []) {
                        $query->orWhereIn('id', $allowedExistingIds);
                    }
                }),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);
    }
}
