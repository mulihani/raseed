@extends('layouts.app')

@section('title', __('messages.department_issues_detail'))

@section('content')
@include('reports.partials.nav', ['pdfRoute' => 'reports.department-issues'])

<form method="GET" class="card stat-card mb-3">
    <div class="card-body row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">{{ __('messages.department') }}</label>
            <select name="department_id" class="form-select">
                <option value="">{{ __('messages.all_departments') }}</option>
                @foreach($filters['departments'] as $department)
                    <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">{{ __('messages.from_date') }}</label>
            <input type="date" name="from" value="{{ request('from') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label">{{ __('messages.to_date') }}</label>
            <input type="date" name="to" value="{{ request('to') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary"><i class="bi bi-funnel"></i> {{ __('messages.filter') }}</button>
            <a href="{{ route('reports.department-issues') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
        </div>
    </div>
</form>

<div class="card stat-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>{{ __('messages.date') }}</th>
                    <th>{{ __('messages.request_number') }}</th>
                    <th>{{ __('messages.department') }}</th>
                    <th>{{ __('messages.warehouse') }}</th>
                    <th>{{ __('messages.ink_code') }}</th>
                    <th>{{ __('messages.manufacturer') }}</th>
                    <th>{{ __('messages.color') }}</th>
                    <th>{{ __('messages.quantity') }}</th>
                    <th>{{ __('messages.notes') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td>{{ $row->issue?->issue_date?->format('Y-m-d') }}</td>
                        <td>{{ $row->issue?->request_number }}</td>
                        <td>{{ $row->issue?->department?->name }}</td>
                        <td>{{ $row->issue?->warehouse?->name }}</td>
                        <td>{{ $row->inkItem?->ink_code }}</td>
                        <td>{{ $row->inkItem?->manufacturer }}</td>
                        <td>{{ $row->inkItem?->color }}</td>
                        <td>{{ $row->quantity }}</td>
                        <td>{{ $row->issue?->notes }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-muted">{{ __('messages.no_records') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div class="small text-muted">{{ $rows->firstItem() ?? 0 }} - {{ $rows->lastItem() ?? 0 }} / {{ $rows->total() }}</div>
        {{ $rows->links() }}
    </div>
</div>
@endsection
