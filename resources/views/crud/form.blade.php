@extends('layouts.app')

@section('title', $title)

@section('content')
<form method="POST" action="{{ isset($row) ? route($route.'.update', $row) : route($route.'.store') }}" class="card stat-card">
    @csrf
    @isset($row) @method('PUT') @endisset
    <div class="card-body row g-3">
        @foreach($fields as $name => $type)
            <div class="col-md-{{ $type === 'textarea' ? '12' : '6' }}">
                @if($type === 'checkbox')
                    <div class="form-check mt-4">
                        <input type="hidden" name="{{ $name }}" value="0">
                        <input class="form-check-input" type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $row->{$name} ?? true))>
                        <label class="form-check-label">{{ __('messages.'.$name) }}</label>
                    </div>
                @elseif($type === 'textarea')
                    <label class="form-label">{{ __('messages.'.$name) }}</label>
                    <textarea class="form-control" name="{{ $name }}" rows="3">{{ old($name, $row->{$name} ?? '') }}</textarea>
                @else
                    <label class="form-label">{{ __('messages.'.$name) }}</label>
                    <input class="form-control" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $row->{$name} ?? '') }}">
                @endif
            </div>
        @endforeach
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <button class="btn btn-primary">{{ __('messages.save') }}</button>
        <a class="btn btn-light" href="{{ route($route.'.index') }}">{{ __('messages.cancel') }}</a>
    </div>
</form>
@endsection
