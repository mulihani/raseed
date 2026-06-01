@extends('layouts.app')

@php($isEdit = isset($issue))

@section('title', $isEdit ? __('messages.edit').' - '.__('messages.issues') : __('messages.new_issue'))

@section('content')
<form method="POST" action="{{ $isEdit ? route('issues.update', $issue) : route('issues.store') }}" class="card stat-card">
    @csrf
    @if($isEdit) @method('PUT') @endif
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-3"><label class="form-label">{{ __('messages.warehouse') }}</label><select name="warehouse_id" id="warehouse" class="form-select">@foreach($warehouses as $w)<option value="{{ $w->id }}" @selected(old('warehouse_id', $issue->warehouse_id ?? null) == $w->id)>{{ $w->name }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label">{{ __('messages.department') }}</label><select name="department_id" class="form-select">@foreach($departments as $d)<option value="{{ $d->id }}" @selected(old('department_id', $issue->department_id ?? null) == $d->id)>{{ $d->name }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label">{{ __('messages.request_number') }}</label><input name="request_number" class="form-control" value="{{ old('request_number', $issue->request_number ?? '') }}"></div>
            <div class="col-md-3"><label class="form-label">{{ __('messages.date') }}</label><input type="date" name="issue_date" value="{{ old('issue_date', $isEdit ? $issue->issue_date->format('Y-m-d') : date('Y-m-d')) }}" class="form-control"></div>
        </div>
        <div id="items"></div>
        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addRow()"><i class="bi bi-plus-lg"></i> {{ __('messages.add_item') }}</button>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <button class="btn btn-primary">{{ __('messages.save') }}</button>
        <a href="{{ route('issues.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
    </div>
</form>
@push('scripts')
<script>
let i = 0;
const existingItems = @json(old('items', $isEdit ? $issue->items->map(fn ($item) => ['ink_item_id' => $item->ink_item_id, 'quantity' => $item->quantity])->values() : []));
const quantityUrl = @json(route('issues.quantity'));
function addRow(item = {}) {
    document.getElementById('items').insertAdjacentHTML('beforeend', `<div class="row g-2 mb-2">
        <div class="col-md-6"><select name="items[${i}][ink_item_id]" class="form-select ink-select">@foreach($inks as $ink)<option value="{{ $ink->id }}">{{ $ink->label }}</option>@endforeach</select></div>
        <div class="col-md-2"><div class="form-control-plaintext available text-muted">-</div></div>
        <div class="col-md-2"><input name="items[${i}][quantity]" type="number" min="1" class="form-control" placeholder="{{ __('messages.quantity') }}"></div>
        <div class="col-md-2"><button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.row').remove()"><i class="bi bi-trash"></i></button></div>
    </div>`);
    const row = document.getElementById('items').lastElementChild;
    if (item.ink_item_id) row.querySelector('.ink-select').value = item.ink_item_id;
    if (item.quantity) row.querySelector(`[name="items[${i}][quantity]"]`).value = item.quantity;
    row.querySelector('.ink-select').addEventListener('change', () => refreshAvailable(row));
    refreshAvailable(row);
    i++;
}

function refreshAvailable(row) {
    const warehouseId = document.getElementById('warehouse').value;
    const inkId = row.querySelector('.ink-select').value;
    const target = row.querySelector('.available');

    if (!warehouseId || !inkId) {
        target.textContent = '-';
        target.className = 'form-control-plaintext available text-muted';
        return;
    }

    target.textContent = '...';
    fetch(`${quantityUrl}?warehouse_id=${warehouseId}&ink_item_id=${inkId}`, {
        headers: {'Accept': 'application/json'}
    })
        .then(response => response.json())
        .then(data => {
            target.textContent = data.quantity ?? 0;
            target.className = Number(data.quantity) > 0
                ? 'form-control-plaintext available text-success fw-semibold'
                : 'form-control-plaintext available text-danger fw-semibold';
        })
        .catch(() => {
            target.textContent = '-';
            target.className = 'form-control-plaintext available text-muted';
        });
}

document.getElementById('warehouse').addEventListener('change', () => {
    document.querySelectorAll('#items .row').forEach(refreshAvailable);
});

if (existingItems.length) {
    existingItems.forEach(addRow);
} else {
    addRow();
}
</script>
@endpush
@endsection
