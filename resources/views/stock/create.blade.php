@extends('layouts.app')

@section('title', __('messages.add_stock_entry'))

@section('content')
<form method="POST" action="{{ route('stock.store') }}" class="card stat-card" id="stockForm">
    @csrf
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">{{ __('messages.add_stock_entry') }}</span>
        <span class="small text-muted">{{ $warehouse->name }}</span>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-3"><label class="form-label">{{ __('messages.date') }}</label><input type="date" name="supply_date" value="{{ date('Y-m-d') }}" class="form-control"></div>
        </div>
        <div id="items"></div>
        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addStockRow()"><i class="bi bi-plus-lg"></i> {{ __('messages.add_item') }}</button>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <button class="btn btn-primary">{{ __('messages.save') }}</button>
        <a href="{{ route('stock.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
    </div>
</form>

@push('scripts')
<script>
let i = 0;
function addStockRow() {
    document.getElementById('items').insertAdjacentHTML('beforeend', `<div class="row g-2 mb-2">
        <div class="col-md-3"><input name="items[${i}][manufacturer]" class="form-control" placeholder="{{ __('messages.manufacturer') }}"></div>
        <div class="col-md-3"><input name="items[${i}][ink_code]" class="form-control" placeholder="{{ __('messages.ink_code') }}"></div>
        <div class="col-md-2"><input name="items[${i}][color]" class="form-control" placeholder="{{ __('messages.color') }}"></div>
        <div class="col-md-2"><input name="items[${i}][quantity]" type="number" min="1" class="form-control" placeholder="{{ __('messages.quantity') }}"></div>
        <div class="col-md-2"><button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.row').remove()"><i class="bi bi-trash"></i></button></div>
    </div>`);
    i++;
}
addStockRow();
</script>
@endpush
@endsection
