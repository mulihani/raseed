@extends('layouts.app')

@section('title', __('messages.profile'))

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <form method="POST" action="{{ route('profile.update') }}" class="card stat-card">
            @csrf
            @method('PATCH')

            <div class="card-body">
                <h2 class="h5 mb-3">{{ __('messages.account_information') }}</h2>

                @if(session('status') === 'profile-updated')
                    <div class="alert alert-success">{{ __('messages.saved') }}</div>
                @endif

                <div class="mb-3">
                    <label for="name" class="form-label">{{ __('messages.name') }}</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('messages.email') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="card-footer bg-white">
                <button class="btn btn-primary">{{ __('messages.save') }}</button>
            </div>
        </form>
    </div>

    <div class="col-lg-6">
        <form method="POST" action="{{ route('password.update') }}" class="card stat-card">
            @csrf
            @method('PUT')

            <div class="card-body">
                <h2 class="h5 mb-3">{{ __('messages.change_password') }}</h2>

                @if(session('status') === 'password-updated')
                    <div class="alert alert-success">{{ __('messages.saved') }}</div>
                @endif

                <div class="mb-3">
                    <label for="current_password" class="form-label">{{ __('messages.current_password') }}</label>
                    <input id="current_password" type="password" name="current_password" class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif" autocomplete="current-password">
                    @foreach($errors->updatePassword->get('current_password') as $message)
                        <div class="invalid-feedback">{{ $message }}</div>
                    @endforeach
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('messages.new_password') }}</label>
                    <input id="password" type="password" name="password" class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif" autocomplete="new-password">
                    @foreach($errors->updatePassword->get('password') as $message)
                        <div class="invalid-feedback">{{ $message }}</div>
                    @endforeach
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">{{ __('messages.confirm_password') }}</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                </div>
            </div>

            <div class="card-footer bg-white">
                <button class="btn btn-primary">{{ __('messages.save') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
