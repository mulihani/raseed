@extends('layouts.app')

@php
    $existingItems = old('items', isset($transfer) ? $transfer->items->map(fn ($item) => [
        'ink_item_id' => $item->ink_item_id,
        'quantity' => $item->quantity,
    ])->values()->all() : []);
@endphp

@section('title', __('messages.stock_transfer'))

@section('content')
<form method="POST" action="{{ isset($transfer) ? route('transfers.update', $transfer) : route('transfers.store') }}" class="card stat-card" id="transferForm">
    @csrf
    @isset($transfer) @method('PUT') @endisset
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <label class="form-label">{{ __('messages.from_warehouse') }}</label>
                <select name="from_warehouse_id" id="fromWarehouse" class="form-select">
                    @foreach($warehouses as $warehouse)
                    <option value="{{ $warehouse->id }}" @selected(old('from_warehouse_id', $transfer->from_warehouse_id ?? null) == $warehouse->id)>{{ $warehouse->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('messages.to_warehouse') }}</label>
                <select name="to_warehouse_id" class="form-select">
                    @foreach($warehouses as $warehouse)
                    <option value="{{ $warehouse->id }}" @selected(old('to_warehouse_id', $transfer->to_warehouse_id ?? null) == $warehouse->id)>{{ $warehouse->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('messages.date') }}</label>
                <input type="date" name="transfer_date" value="{{ old('transfer_date', isset($transfer) ? $transfer->transfer_date->format('Y-m-d') : date('Y-m-d')) }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('messages.notes') }}</label>
                <input name="notes" value="{{ old('notes', $transfer->notes ?? null) }}" class="form-control">
            </div>
        </div>

        <div class="table-responsive mb-3">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>{{ __('messages.ink_code') }}</th>
                        <th style="width: 160px;">{{ __('messages.available_quantity') }}</th>
                        <th style="width: 180px;">{{ __('messages.quantity') }}</th>
                        <th style="width: 70px;"></th>
                    </tr>
                </thead>
                <tbody id="items"></tbody>
            </table>
        </div>

        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addRow()"><i class="bi bi-plus-lg"></i> {{ __('messages.add_item') }}</button>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <button class="btn btn-primary">{{ __('messages.save') }}</button>
        <a href="{{ route('transfers.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
    </div>
</form>

@push('scripts')
<script>
let i = 0;
const existingItems = @json($existingItems);
const quantityUrl = @json(route('transfers.quantity'));
const transferId = @json($transfer->id ?? null);

function addRow(item = {}) {
    document.getElementById('items').insertAdjacentHTML('beforeend', `<tr>
        <td>
            <select name="items[${i}][ink_item_id]" class="form-select ink-select">
                <option value="">{{ __('messages.select_ink') }}</option>
                @foreach($inks as $ink)
                <option value="{{ $ink->id }}">{{ $ink->label }}</option>
                @endforeach
            </select>
        </td>
        <td class="available text-muted">-</td>
        <td><input name="items[${i}][quantity]" type="number" min="1" class="form-control quantity-input" placeholder="{{ __('messages.quantity') }}"></td>
        <td><button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('tr').remove()"><i class="bi bi-trash"></i></button></td>
    </tr>`);

    const row = document.getElementById('items').lastElementChild;
    if (item.ink_item_id) row.querySelector('.ink-select').value = item.ink_item_id;
    if (item.quantity) row.querySelector('.quantity-input').value = item.quantity;
    row.querySelector('.ink-select').addEventListener('change', () => refreshAvailable(row));
    refreshAvailable(row);
    i++;
}

function refreshAvailable(row) {
    const warehouseId = document.getElementById('fromWarehouse').value;
    const inkId = row.querySelector('.ink-select').value;
    const target = row.querySelector('.available');

    if (!warehouseId || !inkId) {
        target.textContent = '-';
        target.className = 'available text-muted';
        return;
    }

    target.textContent = '...';
    const params = new URLSearchParams({warehouse_id: warehouseId, ink_item_id: inkId});
    if (transferId) params.set('transfer_id', transferId);

    fetch(`${quantityUrl}?${params.toString()}`, {
        headers: {'Accept': 'application/json'}
    })
        .then(response => response.json())
        .then(data => {
            target.textContent = data.quantity ?? 0;
            target.className = Number(data.quantity) > 0 ? 'available text-success fw-semibold' : 'available text-danger fw-semibold';
        })
        .catch(() => {
            target.textContent = '-';
            target.className = 'available text-muted';
        });
}

document.getElementById('fromWarehouse').addEventListener('change', () => {
    document.querySelectorAll('#items tr').forEach(refreshAvailable);
});

if (existingItems.length) {
    existingItems.forEach(addRow);
} else {
    addRow();
}
</script>
@endpush
@endsection
