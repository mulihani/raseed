@extends('layouts.app')

@section('title', __('messages.edit').' - '.__('messages.stock'))

@section('content')
<form method="POST" action="{{ route('stock.update', $ink) }}" class="card stat-card">
    @csrf
    @method('PUT')
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">{{ __('messages.manufacturer') }}</label><input name="manufacturer" value="{{ old('manufacturer', $ink->manufacturer) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">{{ __('messages.ink_code') }}</label><input name="ink_code" value="{{ old('ink_code', $ink->ink_code) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">{{ __('messages.color') }}</label><input name="color" value="{{ old('color', $ink->color) }}" class="form-control"></div>
        </div>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <button class="btn btn-primary">{{ __('messages.save') }}</button>
        <a href="{{ route('stock.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
    </div>
</form>
@endsection
