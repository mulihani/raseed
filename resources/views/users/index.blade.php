@extends('layouts.app')
@section('title', __('messages.users'))
@section('content')
<div class="card stat-card">
    <div class="card-header bg-white d-flex justify-content-between">
        <b>{{ __('messages.users') }}</b>
        <a class="btn btn-primary btn-sm" href="{{ route('users.create') }}">{{ __('messages.add') }}</a>
    </div>
    <table class="table mb-0 align-middle">
        <thead>
            <tr>
                <th>{{ __('messages.name') }}</th>
                <th>{{ __('messages.email') }}</th>
                <th>{{ __('messages.roles') }}</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->roles->pluck('name')->join(', ') }}</td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-2">
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-secondary">{{ __('messages.edit') }}</a>
                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">{{ __('messages.delete') }}</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="card-footer">{{ $users->links() }}</div>
</div>
@endsection
