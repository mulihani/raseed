@extends('layouts.app')

@section('title', __('messages.stock_transfer'))

@section('content')
<div class="card stat-card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">{{ __('messages.stock_transfers') }}</span>
        <a href="{{ route('transfers.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> {{ __('messages.add') }}</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('messages.from_warehouse') }}</th>
                    <th>{{ __('messages.to_warehouse') }}</th>
                    <th>{{ __('messages.date') }}</th>
                    <th>{{ __('messages.items') }}</th>
                    <th>{{ __('messages.created_by') }}</th>
                    <th>{{ __('messages.last_updated_by') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                <tr>
                    <td>{{ $row->id }}</td>
                    <td>{{ $row->fromWarehouse?->name ?? '-' }}</td>
                    <td>{{ $row->toWarehouse?->name ?? '-' }}</td>
                    <td>{{ $row->transfer_date->format('Y-m-d') }}</td>
                    <td>{{ $row->items->sum('quantity') }}</td>
                    <td>{{ $row->actor_name }}</td>
                    <td>{{ $row->last_editor_name }}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#transferItems{{ $row->id }}" title="{{ __('messages.view') }}"><i class="bi bi-eye"></i></button>
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('transfers.edit', $row) }}" title="{{ __('messages.edit') }}"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('transfers.destroy', $row) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="{{ __('messages.delete') }}" onclick="return confirm('{{ __('messages.confirm_delete') }}')"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-muted">{{ __('messages.no_records') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $rows->links() }}</div>
</div>
@foreach($rows as $row)
<div class="modal fade" id="transferItems{{ $row->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('messages.items') }} #{{ $row->id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('messages.close') }}"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>{{ __('messages.ink_code') }}</th><th>{{ __('messages.manufacturer') }}</th><th>{{ __('messages.color') }}</th><th>{{ __('messages.quantity') }}</th></tr></thead>
                        <tbody>
                            @foreach($row->items as $item)
                            <tr>
                                <td>{{ $item->inkItem?->ink_code ?? '-' }}</td>
                                <td>{{ $item->inkItem?->manufacturer ?? '-' }}</td>
                                <td>{{ $item->inkItem?->color ?? '-' }}</td>
                                <td>{{ $item->quantity }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection
