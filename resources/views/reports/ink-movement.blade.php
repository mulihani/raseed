@extends('layouts.app')

@section('title', __('messages.ink_movement_report'))

@section('content')
@include('reports.partials.nav')
<form class="card stat-card mb-3">
    <div class="card-body row g-2">
        <div class="col-md-3">
            <select name="ink_item_id" class="form-select">
                <option value="">{{ __('messages.select_ink') }}</option>
                @foreach($filters['inks'] as $ink)
                    <option value="{{ $ink->id }}" @selected((string) request('ink_item_id') === (string) $ink->id)>{{ $ink->label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="warehouse_id" class="form-select">
                <option value="">{{ __('messages.all_warehouses') }}</option>
                @foreach($filters['warehouses'] as $warehouse)
                    <option value="{{ $warehouse->id }}" @selected((string) request('warehouse_id') === (string) $warehouse->id)>{{ $warehouse->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><input type="date" name="from" value="{{ request('from') }}" class="form-control"></div>
        <div class="col-md-2"><input type="date" name="to" value="{{ request('to') }}" class="form-control"></div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary w-100">{{ __('messages.filter') }}</button>
            <button name="pdf" value="1" class="btn btn-danger">{{ __('messages.pdf') }}</button>
        </div>
    </div>
</form>

@if(session('error'))
    <div class="alert alert-warning">{{ session('error') }}</div>
@endif

@if($selectedInk)
    <div class="card stat-card mb-3">
        <div class="card-body row g-3">
            <div class="col-md-3"><strong>{{ __('messages.ink_code') }}:</strong> {{ $selectedInk->ink_code }}</div>
            <div class="col-md-3"><strong>{{ __('messages.manufacturer') }}:</strong> {{ $selectedInk->manufacturer }}</div>
            <div class="col-md-3"><strong>{{ __('messages.color') }}:</strong> {{ $selectedInk->color }}</div>
            <div class="col-md-3"><strong>{{ __('messages.minimum_stock_alert') }}:</strong> {{ $selectedInk->minimum_stock_alert }}</div>
        </div>
    </div>
@else
    <div class="alert alert-info">{{ __('messages.select_ink_to_view_movement') }}</div>
@endif

@if($selectedInk)
<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card stat-card"><div class="card-body"><div class="text-muted">{{ __('messages.total_supplied') }}</div><h4>{{ $totals['supplied'] }}</h4></div></div></div>
    <div class="col-md-4"><div class="card stat-card"><div class="card-body"><div class="text-muted">{{ __('messages.total_issued') }}</div><h4>{{ $totals['issued'] }}</h4></div></div></div>
    <div class="col-md-4"><div class="card stat-card"><div class="card-body"><div class="text-muted">{{ __('messages.net_quantity') }}</div><h4>{{ $totals['net'] }}</h4></div></div></div>
</div>

<div class="card stat-card mb-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">{{ __('messages.supply_transactions') }}</span>
        <a href="{{ route('reports.ink-movement.supplies-pdf', request()->only(['ink_item_id', 'warehouse_id', 'from', 'to'])) }}" class="btn btn-danger btn-sm">
            <i class="bi bi-filetype-pdf"></i> {{ __('messages.pdf') }}
        </a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>{{ __('messages.date') }}</th><th>{{ __('messages.ink_code') }}</th><th>{{ __('messages.warehouse') }}</th><th>{{ __('messages.quantity') }}</th><th>{{ __('messages.user') }}</th><th>{{ __('messages.notes') }}</th></tr></thead>
            <tbody>
                @forelse($supplies as $item)
                    <tr>
                        <td>{{ $item->supply->supply_date?->format('Y-m-d') }}</td>
                        <td>{{ $item->inkItem->ink_code }}</td>
                        <td>{{ $item->supply->warehouse?->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->supply?->actor_name }}</td>
                        <td>{{ $item->supply->notes }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">{{ __('messages.no_records') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div class="small text-muted">{{ $supplies->firstItem() ?? 0 }} - {{ $supplies->lastItem() ?? 0 }} / {{ $supplies->total() }}</div>
        {{ $supplies->links() }}
    </div>
</div>

<div class="card stat-card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">{{ __('messages.issue_transactions') }}</span>
        <a href="{{ route('reports.ink-movement.issues-pdf', request()->only(['ink_item_id', 'warehouse_id', 'from', 'to'])) }}" class="btn btn-danger btn-sm">
            <i class="bi bi-filetype-pdf"></i> {{ __('messages.pdf') }}
        </a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>{{ __('messages.date') }}</th><th>{{ __('messages.request_number') }}</th><th>{{ __('messages.ink_code') }}</th><th>{{ __('messages.warehouse') }}</th><th>{{ __('messages.department') }}</th><th>{{ __('messages.quantity') }}</th><th>{{ __('messages.user') }}</th><th>{{ __('messages.notes') }}</th></tr></thead>
            <tbody>
                @forelse($issues as $item)
                    <tr>
                        <td>{{ $item->issue->issue_date?->format('Y-m-d') }}</td>
                        <td>{{ $item->issue->request_number }}</td>
                        <td>{{ $item->inkItem->ink_code }}</td>
                        <td>{{ $item->issue->warehouse?->name }}</td>
                        <td>{{ $item->issue->department?->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->issue?->actor_name }}</td>
                        <td>{{ $item->issue->notes }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">{{ __('messages.no_records') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div class="small text-muted">{{ $issues->firstItem() ?? 0 }} - {{ $issues->lastItem() ?? 0 }} / {{ $issues->total() }}</div>
        {{ $issues->links() }}
    </div>
</div>
@endif
@endsection
