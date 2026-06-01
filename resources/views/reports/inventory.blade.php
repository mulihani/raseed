@extends('layouts.app')

@section('title', __('messages.inventory_report'))

@section('content')
@include('reports.partials.nav', ['pdfRoute' => 'reports.inventory'])
<div class="card stat-card"><div class="table-responsive"><table class="table mb-0">
    <thead><tr><th>{{ __('messages.warehouse') }}</th><th>{{ __('messages.ink_code') }}</th><th>{{ __('messages.manufacturer') }}</th><th>{{ __('messages.current_quantity') }}</th><th>{{ __('messages.minimum_stock_alert') }}</th><th>{{ __('messages.status') }}</th></tr></thead>
    <tbody>@foreach($rows as $row)<tr><td>{{ $row->warehouse->name }}</td><td>{{ $row->ink_item->ink_code }}</td><td>{{ $row->ink_item->manufacturer }}</td><td>{{ $row->quantity }}</td><td>{{ $row->ink_item->minimum_stock_alert }}</td><td><span class="badge text-bg-{{ $row->is_low ? 'danger' : 'success' }}">{{ $row->is_low ? __('messages.low_stock') : __('messages.available') }}</span></td></tr>@endforeach</tbody>
</table></div>
<div class="card-footer bg-white d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
    <div class="small text-muted">{{ $rows->firstItem() ?? 0 }} - {{ $rows->lastItem() ?? 0 }} / {{ $rows->total() }}</div>
    {{ $rows->links() }}
</div></div>
@endsection
