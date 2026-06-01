@extends('layouts.app')

@section('title', __('messages.ink_items'))

@section('content')
<div class="mb-3 d-flex flex-wrap gap-2">
    <a href="{{ route('stock.index') }}" class="btn btn-outline-secondary btn-sm">{{ __('messages.stock') }}</a>
    <a href="{{ route('stock.ink-catalog') }}" class="btn btn-primary btn-sm">{{ __('messages.ink_items') }}</a>
    <a href="{{ route('stock.ink-catalog.pdf', request()->only('ink_item_id')) }}" class="btn btn-danger btn-sm"><i class="bi bi-filetype-pdf"></i> {{ __('messages.pdf') }}</a>
</div>

<form method="GET" class="card stat-card mb-3" id="inkCatalogSearchForm">
    <div class="card-body row g-2 align-items-end">
        <div class="col-md-6">
            <label class="form-label">{{ __('messages.search_by_ink_code') }}</label>
            <input type="text" class="form-control" list="inkCatalogOptionsList" id="inkCatalogSearchInput" value="{{ $selectedInk?->label }}" placeholder="{{ __('messages.type_to_filter') }}" autocomplete="off">
            <input type="hidden" name="ink_item_id" id="inkCatalogSearchId" value="{{ request('ink_item_id') }}">
            <datalist id="inkCatalogOptionsList">
                @foreach($inkOptions as $ink)
                    <option value="{{ $ink->label }}" data-id="{{ $ink->id }}"></option>
                @endforeach
            </datalist>
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100">{{ __('messages.filter') }}</button>
        </div>
        <div class="col-md-3">
            <a href="{{ route('stock.ink-catalog') }}" class="btn btn-outline-secondary w-100">{{ __('messages.clear_filter') }}</a>
        </div>
    </div>
</form>

<div class="card stat-card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">{{ __('messages.ink_items') }}</span>
        @if($isSuperAdmin)
        <a href="{{ route('ink-items.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> {{ __('messages.add') }}</a>
        @endif
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('messages.ink_code') }}</th>
                    <th>{{ __('messages.manufacturer') }}</th>
                    <th>{{ __('messages.color') }}</th>
                    <th>{{ __('messages.minimum_stock_alert') }}</th>
                    <th>{{ __('messages.current_quantity') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                <tr>
                    <td>{{ $row->ink_code }}</td>
                    <td>{{ $row->manufacturer ?? '-' }}</td>
                    <td>{{ $row->color ?? '-' }}</td>
                    <td>{{ $row->minimum_stock_alert }}</td>
                    <td>{{ $row->available_quantity }}</td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('reports.ink-movement', ['ink_item_id' => $row->id]) }}" title="{{ __('messages.ink_movement_report') }}"><i class="bi bi-graph-up"></i></a>
                        @if($isSuperAdmin)
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('ink-items.edit', $row) }}" title="{{ __('messages.edit') }}"><i class="bi bi-pencil"></i></a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-muted">{{ __('messages.no_records') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div class="small text-muted">{{ $rows->firstItem() ?? 0 }} - {{ $rows->lastItem() ?? 0 }} / {{ $rows->total() }}</div>
        {{ $rows->links() }}
    </div>
</div>
@push('scripts')
<script>
(() => {
    const input = document.getElementById('inkCatalogSearchInput');
    const hidden = document.getElementById('inkCatalogSearchId');
    const form = document.getElementById('inkCatalogSearchForm');
    const options = Array.from(document.querySelectorAll('#inkCatalogOptionsList option'));

    input.addEventListener('input', () => {
        const option = options.find(option => option.value === input.value);
        hidden.value = option ? option.dataset.id : '';
        if (option) form.submit();
    });
})();
</script>
@endpush
@endsection
