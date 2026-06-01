@extends('layouts.app')

@php
    $isEdit = isset($supply);
    $existingItems = old('items', $isEdit
        ? $supply->items->map(fn ($item) => [
            'ink_item_id' => $item->ink_item_id,
            'quantity' => $item->quantity,
            'color' => $item->inkItem?->color,
        ])->values()
        : []
    );
@endphp

@section('title', $isEdit ? __('messages.edit').' - '.__('messages.supplies') : __('messages.new_supply'))

@section('content')
<form method="POST" action="{{ $isEdit ? route('supplies.update', $supply) : route('supplies.store') }}" class="card stat-card" id="txForm">
    @csrf
    @if($isEdit) @method('PUT') @endif
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-4"><label class="form-label">{{ __('messages.warehouse') }}</label><select name="warehouse_id" class="form-select">@foreach($warehouses as $w)<option value="{{ $w->id }}" @selected(old('warehouse_id', $supply->warehouse_id ?? null) == $w->id)>{{ $w->name }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label">{{ __('messages.date') }}</label><input type="date" name="supply_date" value="{{ old('supply_date', $isEdit ? $supply->supply_date->format('Y-m-d') : date('Y-m-d')) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">{{ __('messages.notes') }}</label><input name="notes" value="{{ old('notes', $supply->notes ?? '') }}" class="form-control"></div>
        </div>
        <div id="items"></div>
        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addRow()"><i class="bi bi-plus-lg"></i> {{ __('messages.add_item') }}</button>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <button class="btn btn-primary">{{ __('messages.save') }}</button>
        <a href="{{ route('supplies.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
    </div>
</form>
@push('scripts')
<script>
let i = 0;
const existingItems = @json($existingItems);
function addRow(item = {}) {
    document.getElementById('items').insertAdjacentHTML('beforeend', `<div class="row g-2 mb-2">
        <div class="col-md-4"><select name="items[${i}][ink_item_id]" class="form-select"><option value="">{{ __('messages.auto_add_new_ink') }}</option>@foreach($inks as $ink)<option value="{{ $ink->id }}">{{ $ink->label }}</option>@endforeach</select></div>
        <div class="col-md-2"><input name="items[${i}][ink_code]" class="form-control" placeholder="{{ __('messages.ink_code') }}"></div>
        <div class="col-md-2"><input name="items[${i}][manufacturer]" class="form-control" placeholder="{{ __('messages.manufacturer') }}"></div>
        <div class="col-md-1"><input name="items[${i}][color]" class="form-control" placeholder="{{ __('messages.color') }}"></div>
        <div class="col-md-1"><input name="items[${i}][quantity]" type="number" min="1" class="form-control" placeholder="{{ __('messages.quantity') }}"></div>
        <div class="col-md-2"><button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.row').remove()"><i class="bi bi-trash"></i></button></div>
    </div>`);
    const row = document.getElementById('items').lastElementChild;
    if (item.ink_item_id) row.querySelector('select').value = item.ink_item_id;
    if (item.color) row.querySelector(`[name="items[${i}][color]"]`).value = item.color;
    if (item.quantity) row.querySelector(`[name="items[${i}][quantity]"]`).value = item.quantity;
    i++;
}
if (existingItems.length) {
    existingItems.forEach(addRow);
} else {
    addRow();
}
</script>
@endpush
@endsection
