@extends('layouts.app')
@section('title', __('messages.roles'))
@section('content')
<div class="card stat-card">
    <div class="card-header bg-white d-flex justify-content-between">
        <b>{{ __('messages.roles') }}</b>
        <a class="btn btn-primary btn-sm" href="{{ route('roles.create') }}">{{ __('messages.add') }}</a>
    </div>
    <table class="table mb-0 align-middle">
        <thead>
            <tr>
                <th>{{ __('messages.name') }}</th>
                <th>{{ __('messages.permissions') }}</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($roles as $role)
                <tr>
                    <td>{{ $role->name }}</td>
                    <td>{{ $role->permissions->pluck('name')->join(', ') }}</td>
                    <td class="text-end">
                        @if($role->name === 'Super Admin')
                            <span class="badge text-bg-secondary">{{ __('messages.protected') }}</span>
                        @else
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-outline-secondary">{{ __('messages.edit') }}</a>
                                <form method="POST" action="{{ route('roles.destroy', $role) }}" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">{{ __('messages.delete') }}</button>
                                </form>
                            </div>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="card-footer">{{ $roles->links() }}</div>
</div>
@endsection
