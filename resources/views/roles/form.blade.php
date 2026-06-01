@extends('layouts.app')
@section('title', __('messages.roles'))
@section('content')
<form method="POST" action="{{ isset($role) ? route('roles.update',$role) : route('roles.store') }}" class="card stat-card">@csrf @isset($role)@method('PUT')@endisset<div class="card-body"><label class="form-label">{{ __('messages.name') }}</label><input name="name" class="form-control mb-3" value="{{ old('name',$role->name ?? '') }}"><div class="row">@foreach($permissions as $permission)<div class="col-md-3"><label class="form-check"><input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->name }}" @checked(isset($role) && $role->hasPermissionTo($permission->name))> {{ $permission->name }}</label></div>@endforeach</div></div><div class="card-footer bg-white"><button class="btn btn-primary">{{ __('messages.save') }}</button></div></form>
@endsection
