@extends('layouts.app')

@section('title', $title)

@section('content')
@php($bulkDeleteEnabled = ($route ?? null) === 'ink-items')

@isset($inkOptions)
<form method="GET" class="card stat-card mb-3" id="inkSearchForm">
    <div class="card-body row g-2 align-items-end">
        <div class="col-md-6">
            <label class="form-label">{{ __('messages.search_by_ink_code') }}</label>
            <input type="text" class="form-control" list="inkOptionsList" id="inkSearchInput" value="{{ $selectedInk?->label }}" placeholder="{{ __('messages.type_to_filter') }}" autocomplete="off">
            <input type="hidden" name="ink_item_id" id="inkSearchId" value="{{ request('ink_item_id') }}">
            @isset($statusFilter)
                @if($statusFilter !== 'all')
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                @endif
            @endisset
            <datalist id="inkOptionsList">
                @foreach($inkOptions as $ink)
                    <option value="{{ $ink->label }}" data-id="{{ $ink->id }}"></option>
                @endforeach
            </datalist>
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100">{{ __('messages.filter') }}</button>
        </div>
        <div class="col-md-3">
            <a href="{{ route($route.'.index') }}" class="btn btn-outline-secondary w-100">{{ __('messages.clear_filter') }}</a>
        </div>
        @isset($statusFilter)
            <div class="col-12">
                <div class="btn-group btn-group-sm" role="group" aria-label="{{ __('messages.status') }}">
                    <a class="btn {{ $statusFilter === 'all' ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route($route.'.index', array_filter(['ink_item_id' => request('ink_item_id')])) }}">{{ __('messages.all_inks') }}</a>
                    <a class="btn {{ $statusFilter === 'active' ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route($route.'.index', array_filter(['ink_item_id' => request('ink_item_id'), 'status' => 'active'])) }}">{{ __('messages.active_inks') }}</a>
                    <a class="btn {{ $statusFilter === 'inactive' ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route($route.'.index', array_filter(['ink_item_id' => request('ink_item_id'), 'status' => 'inactive'])) }}">{{ __('messages.inactive_inks') }}</a>
                </div>
            </div>
        @endisset
    </div>
</form>
@endisset

<div class="card stat-card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">{{ $title }}</span>
        <div class="d-flex gap-2">
            @if($bulkDeleteEnabled)
                <form method="POST" action="{{ route('ink-items.bulk-destroy') }}" id="bulkDeleteForm" class="d-inline" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm" id="bulkDeleteButton" disabled>
                        <i class="bi bi-trash"></i> {{ __('messages.delete_selected') }}
                    </button>
                </form>
            @endif
            <a href="{{ route($route.'.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> {{ __('messages.add') }}</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    @if($bulkDeleteEnabled)
                        <th style="width: 44px;"><input type="checkbox" class="form-check-input" id="selectAllRows" title="{{ __('messages.select_all') }}"></th>
                    @endif
                    @foreach($columns as $column)<th>{{ __('messages.'.$column) }}</th>@endforeach<th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($rows as $row)
                <tr>
                    @if($bulkDeleteEnabled)
                        <td><input type="checkbox" class="form-check-input bulk-row-checkbox" name="ink_item_ids[]" value="{{ $row->id }}" form="bulkDeleteForm"></td>
                    @endif
                    @foreach($columns as $column)
                        <td>
                            @if($column === 'is_active')
                                <span class="badge {{ $row->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $row->is_active ? __('messages.active') : __('messages.inactive') }}
                                </span>
                            @else
                                {{ $row->{$column} }}
                            @endif
                        </td>
                    @endforeach
                    <td class="text-end">
                        @if(!empty($showInkMovementLink))
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('reports.ink-movement', ['ink_item_id' => $row->id]) }}" title="{{ __('messages.ink_movement_report') }}"><i class="bi bi-graph-up"></i></a>
                        @endif
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route($route.'.edit', $row) }}"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route($route.'.destroy', $row) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('{{ __('messages.confirm_delete') }}')"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($columns) + 1 + ($bulkDeleteEnabled ? 1 : 0) }}" class="text-muted">{{ __('messages.no_records') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div class="small text-muted">{{ $rows->firstItem() ?? 0 }} - {{ $rows->lastItem() ?? 0 }} / {{ $rows->total() }}</div>
        {{ $rows->onEachSide(1)->links() }}
    </div>
</div>
@isset($inkOptions)
@push('scripts')
<script>
(() => {
    const input = document.getElementById('inkSearchInput');
    const hidden = document.getElementById('inkSearchId');
    const form = document.getElementById('inkSearchForm');
    const options = Array.from(document.querySelectorAll('#inkOptionsList option'));

    input.addEventListener('input', () => {
        const option = options.find(option => option.value === input.value);
        hidden.value = option ? option.dataset.id : '';
        if (option) form.submit();
    });

    const selectAll = document.getElementById('selectAllRows');
    const bulkButton = document.getElementById('bulkDeleteButton');
    const checkboxes = Array.from(document.querySelectorAll('.bulk-row-checkbox'));

    const refreshBulkButton = () => {
        if (!bulkButton) return;

        bulkButton.disabled = !checkboxes.some(checkbox => checkbox.checked);
    };

    if (selectAll) {
        selectAll.addEventListener('change', () => {
            checkboxes.forEach(checkbox => checkbox.checked = selectAll.checked);
            refreshBulkButton();
        });
    }

    checkboxes.forEach(checkbox => checkbox.addEventListener('change', () => {
        if (selectAll) {
            selectAll.checked = checkboxes.length > 0 && checkboxes.every(checkbox => checkbox.checked);
        }

        refreshBulkButton();
    }));
})();
</script>
@endpush
@endisset
@endsection
