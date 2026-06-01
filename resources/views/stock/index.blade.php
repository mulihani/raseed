@extends('layouts.app')

@section('title', __('messages.stock'))

@section('content')
<div class="mb-3 d-flex flex-wrap gap-2">
    <a href="{{ route('stock.index', request()->only('warehouse_id')) }}" class="btn btn-primary btn-sm">{{ __('messages.stock') }}</a>
    <a href="{{ route('stock.ink-catalog') }}" class="btn btn-outline-secondary btn-sm">{{ __('messages.ink_items') }}</a>
    <a href="{{ route('stock.warehouse-stock.pdf', ['warehouse_id' => $warehouse->id]) }}" class="btn btn-danger btn-sm"><i class="bi bi-filetype-pdf"></i> {{ __('messages.pdf') }}</a>
</div>

<div class="card stat-card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">{{ __('messages.stock') }}</span>
        @if($isSuperAdmin)
        <a href="{{ route('stock.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> {{ __('messages.add') }}</a>
        @endif
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('stock.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="warehouse_id" class="form-label">{{ __('messages.warehouse') }}</label>
                <select name="warehouse_id" id="warehouse_id" class="form-select" onchange="this.form.submit()">
                    @foreach($warehouses as $item)
                    <option value="{{ $item->id }}" @selected($warehouse->id === $item->id)>{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-funnel"></i> {{ __('messages.filter') }}
                </button>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('messages.date') }}</th>
                    <th>{{ __('messages.manufacturer') }}</th>
                    <th>{{ __('messages.ink_code') }}</th>
                    <th>{{ __('messages.color') }}</th>
                    <th>{{ __('messages.total_input') }}</th>
                    <th>{{ __('messages.total_output') }}</th>
                    <th>{{ __('messages.current_quantity') }}</th>
                    @if($isSuperAdmin)<th></th>@endif
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                <tr>
                    <td>{{ $row->last_supply_date ? \Illuminate\Support\Carbon::parse($row->last_supply_date)->format('Y-m-d') : '-' }}</td>
                    <td>{{ $row->manufacturer ?? '-' }}</td>
                    <td>{{ $row->ink_code }}</td>
                    <td>{{ $row->color ?? '-' }}</td>
                    <td>{{ $row->total_supplied }}</td>
                    <td>{{ $row->total_issued }}</td>
                    <td>{{ $row->available_quantity }}</td>
                    @if($isSuperAdmin)
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('stock.edit', $row) }}" title="{{ __('messages.edit') }}"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('stock.destroy', $row) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('{{ __('messages.confirm_delete') }}')" title="{{ __('messages.delete') }}"><i class="bi bi-trash"></i></button></form>
                    </td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="{{ $isSuperAdmin ? 8 : 7 }}" class="text-muted">{{ __('messages.no_records') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $rows->links() }}</div>
</div>
@endsection
