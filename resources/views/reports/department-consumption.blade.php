@extends('layouts.app')

@section('title', __('messages.department_consumption_summary'))

@section('content')
@include('reports.partials.nav', ['pdfRoute' => 'reports.department-consumption'])

<form method="GET" class="card stat-card mb-3">
    <div class="card-body row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">{{ __('messages.from_date') }}</label>
            <input type="date" name="from" value="{{ request('from') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('messages.to_date') }}</label>
            <input type="date" name="to" value="{{ request('to') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary"><i class="bi bi-funnel"></i> {{ __('messages.filter') }}</button>
            <a href="{{ route('reports.department-consumption') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
        </div>
    </div>
</form>

<div class="card stat-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>{{ __('messages.department') }}</th>
                    <th>{{ __('messages.total_issued_inks') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td>{{ $row->name }}</td>
                        <td>{{ $row->total_quantity }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="text-muted">{{ __('messages.no_records') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
