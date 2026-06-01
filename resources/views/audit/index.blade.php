@extends('layouts.app')
@section('title', __('messages.audit_logs'))
@section('content')
<div class="card stat-card"><table class="table mb-0"><thead><tr><th>{{ __('messages.user') }}</th><th>{{ __('messages.action') }}</th><th>{{ __('messages.table') }}</th><th>{{ __('messages.ip_address') }}</th><th>{{ __('messages.date') }}</th></tr></thead><tbody>@foreach($logs as $log)<tr><td>{{ $log->user->name ?? '-' }}</td><td>{{ $log->action }}</td><td>{{ $log->table_name }}</td><td>{{ $log->ip_address }}</td><td>{{ $log->created_at }}</td></tr>@endforeach</tbody></table><div class="card-footer">{{ $logs->links() }}</div></div>
@endsection
