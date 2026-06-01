@extends('layouts.app')

@section('title', __('messages.consumption_report'))

@section('content')
@include('reports.partials.nav')
<form class="card stat-card mb-3"><div class="card-body row g-2">
    <div class="col-md-3"><select name="department_id" class="form-select"><option value="">{{ __('messages.department') }}</option>@foreach($filters['departments'] as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select></div>
    <div class="col-md-3"><select name="warehouse_id" class="form-select"><option value="">{{ __('messages.warehouse') }}</option>@foreach($filters['warehouses'] as $w)<option value="{{ $w->id }}">{{ $w->name }}</option>@endforeach</select></div>
    <div class="col-md-2"><input type="date" name="from" class="form-control"></div>
    <div class="col-md-2"><input type="date" name="to" class="form-control"></div>
    <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary w-100">{{ __('messages.filter') }}</button><button name="pdf" value="1" class="btn btn-danger">{{ __('messages.pdf') }}</button></div>
</div></form>
<div class="card stat-card"><table class="table mb-0"><thead><tr><th>{{ __('messages.ink_code') }}</th><th>{{ __('messages.manufacturer') }}</th><th>{{ __('messages.total_quantity') }}</th></tr></thead><tbody>@foreach($rows as $row)<tr><td>{{ $row->inkItem->ink_code }}</td><td>{{ $row->inkItem->manufacturer }}</td><td>{{ $row->total_quantity }}</td></tr>@endforeach</tbody></table></div>
@endsection
