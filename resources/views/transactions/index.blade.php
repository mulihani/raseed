@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="card stat-card">
    <div class="card-header bg-white d-flex justify-content-between">
        <span class="fw-semibold">{{ $title }}</span>
        <a href="{{ route($type.'.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> {{ __('messages.add') }}</a>
    </div>
    <div class="table-responsive"><table class="table table-hover mb-0 align-middle">
        @if($type === 'issues')
            <thead><tr><th>{{ __('messages.date') }}</th><th>{{ __('messages.request_number') }}</th><th>{{ __('messages.department') }}</th><th>{{ __('messages.items') }}</th><th>{{ __('messages.created_by') }}</th><th>{{ __('messages.last_updated_by') }}</th><th></th></tr></thead>
        @else
            <thead><tr><th>#</th><th>{{ __('messages.warehouse') }}</th><th>{{ __('messages.date') }}</th><th>{{ __('messages.items') }}</th><th>{{ __('messages.created_by') }}</th><th>{{ __('messages.last_updated_by') }}</th><th></th></tr></thead>
        @endif
        <tbody>
            @forelse($rows as $row)
            <tr>
                @if($type === 'issues')
                    <td>{{ $row->issue_date->format('Y-m-d') }}</td>
                    <td>{{ $row->request_number }}</td>
                    <td>{{ $row->department->name }}</td>
                    <td>{{ $row->items->sum('quantity') }}</td>
                    <td>{{ $row->actor_name }}</td>
                    <td>{{ $row->last_editor_name }}</td>
                @else
                    <td>{{ $row->id }}</td>
                    <td>{{ $row->warehouse->name }}</td>
                    <td>{{ $row->supply_date->format('Y-m-d') }}</td>
                    <td>{{ $row->items->sum('quantity') }}</td>
                    <td>{{ $row->actor_name }}</td>
                    <td>{{ $row->last_editor_name }}</td>
                @endif
                <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#{{ $type }}Items{{ $row->id }}" title="{{ __('messages.view') }}"><i class="bi bi-eye"></i></button>
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route($type.'.edit', $row) }}" title="{{ __('messages.edit') }}"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route($type.'.destroy', $row) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" title="{{ __('messages.delete') }}" onclick="return confirm('{{ __('messages.confirm_delete') }}')"><i class="bi bi-trash"></i></button></form>
                </td>
            </tr>
            @empty<tr><td colspan="7" class="text-muted">{{ __('messages.no_records') }}</td></tr>@endforelse
        </tbody>
    </table></div>
    <div class="card-footer bg-white">{{ $rows->links() }}</div>
</div>
@if(in_array($type, ['supplies', 'issues']))
    @foreach($rows as $row)
    <div class="modal fade" id="{{ $type }}Items{{ $row->id }}" tabindex="-1" aria-hidden="true">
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
@endif
@endsection
