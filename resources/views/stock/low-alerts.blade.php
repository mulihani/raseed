@extends('layouts.app')

@section('title', __('messages.stock_alerts'))

@section('content')

<form method="GET" class="card stat-card mb-3">
    <div class="card-body row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">{{ __('messages.alert_status') }}</label>
            <select name="status" class="form-select">
                <option value="">{{ __('messages.all_statuses') }}</option>
                <option value="expired" @selected(request('status') === 'expired')>{{ __('messages.expired') }}</option>
                <option value="low" @selected(request('status') === 'low')>{{ __('messages.near_expiry') }}</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('messages.warehouse') }}</label>
            <select name="warehouse_id" class="form-select">
                <option value="">{{ __('messages.all_warehouses') }}</option>
                @foreach($warehouses as $warehouse)
                    <option value="{{ $warehouse->id }}" @selected(request('warehouse_id') == $warehouse->id)>{{ $warehouse->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary"><i class="bi bi-funnel"></i> {{ __('messages.filter') }}</button>
            <a href="{{ route('stock-alerts.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
            <a href="{{ route('stock-alerts.index', array_merge(request()->query(), ['pdf' => 1])) }}" class="btn btn-danger"><i class="bi bi-filetype-pdf"></i> {{ __('messages.pdf') }}</a>
        </div>
    </div>
</form>

<div class="card stat-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>{{ __('messages.warehouse') }}</th>
                    <th>{{ __('messages.ink_code') }}</th>
                    <th>{{ __('messages.manufacturer') }}</th>
                    <th>{{ __('messages.quantity') }}</th>
                    <th>{{ __('messages.minimum_stock_alert') }}</th>
                    <th>{{ __('messages.status') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td>{{ $row->warehouse->name }}</td>
                        <td>{{ $row->ink_item->ink_code }}</td>
                        <td>{{ $row->ink_item->manufacturer }}</td>
                        <td class="fw-bold {{ $row->quantity === 0 ? 'text-danger' : 'text-warning' }}">{{ $row->quantity }}</td>
                        <td>{{ $row->ink_item->minimum_stock_alert }}</td>
                        <td><span class="badge text-bg-{{ $row->quantity === 0 ? 'danger' : 'warning' }}">{{ $row->quantity === 0 ? __('messages.expired') : __('messages.near_expiry') }}</span></td>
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
@endsection
