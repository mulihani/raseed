@extends('layouts.app')

@section('title', __('messages.dashboard'))

@section('content')
<div class="card stat-card mb-4">
    <div class="card-header bg-white">
        <span class="fw-semibold">{{ __('messages.quick_search') }}</span>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @can('stock issue')
            <div class="col-lg-6">
                <label class="form-label">{{ __('messages.search_issue_by_request_number') }}</label>
                <div class="input-group">
                    <input type="text" class="form-control" list="issueSearchOptionsList" id="issueSearchInput" placeholder="{{ __('messages.type_request_number') }}" autocomplete="off">
                    <input type="hidden" id="issueSearchId">
                    <button type="button" class="btn btn-primary" id="openIssueButton">{{ __('messages.open') }}</button>
                </div>
                <datalist id="issueSearchOptionsList">
                    @foreach($issueSearchOptions as $issue)
                        <option value="{{ $issue->request_number }}" data-id="{{ $issue->id }}">
                            {{ $issue->request_number }} - {{ $issue->department?->name }} - {{ $issue->issue_date?->format('Y-m-d') }}
                        </option>
                    @endforeach
                </datalist>
            </div>
            @endcan

            @can('view reports')
            <div class="col-lg-6">
                <label class="form-label">{{ __('messages.search_by_ink_code') }}</label>
                <div class="input-group">
                    <input type="text" class="form-control" list="dashboardInkOptionsList" id="dashboardInkSearchInput" placeholder="{{ __('messages.type_to_filter') }}" autocomplete="off">
                    <input type="hidden" id="dashboardInkSearchId">
                    <button type="button" class="btn btn-primary" id="openInkButton">{{ __('messages.open') }}</button>
                </div>
                <datalist id="dashboardInkOptionsList">
                    @foreach($inkSearchOptions as $ink)
                        <option value="{{ $ink->label }}" data-id="{{ $ink->id }}"></option>
                    @endforeach
                </datalist>
            </div>
            @endcan
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="text-muted">{{ __('messages.ink_items') }}</div><div class="h3">{{ $totalInkItems }}</div></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="text-muted">{{ __('messages.current_stock') }}</div><div class="h3">{{ $currentStock }}</div></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="card-body "><div class="text-muted">{{ __('messages.expired_inks') }}</div><div class="h3 text-danger">{{ $expiredStocksCount }}</div></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="text-muted">{{ __('messages.low_inks') }}</div><div class="h3 text-warning">{{ $lowStocksCount }}</div></div></div></div>
</div>
<div class="row g-4">
    <div class="col-lg-12">
        <div class="card stat-card h-100">
            <div class="card-header bg-white">
                <span class="fw-semibold">{{ __('messages.top_issued_inks') }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('messages.ink_code') }}</th>
                            <th>{{ __('messages.manufacturer') }}</th>
                            <th>{{ __('messages.issue_count') }}</th>
                            <th>{{ __('messages.issued_quantity') }}</th>
                            <th>{{ __('messages.remaining_quantity') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topIssuedInks as $ink)
                            <tr>
                                <td>
                                    <a href="{{ route('reports.ink-movement', ['ink_item_id' => $ink->id]) }}" class="text-decoration-none fw-semibold">
                                        {{ $ink->ink_code }} 
                                    </a>
                                </td>
                                <td>{{ $ink->manufacturer }}</td>
                                <td>{{ $ink->issue_count }}</td>
                                <td>{{ $ink->issued_quantity }}</td>
                                <td>{{ $ink->remaining_quantity }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-muted">{{ __('messages.no_records') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">@include('partials.transaction-list', ['title' => __('messages.recent_supplies'), 'rows' => $recentSupplies])</div>
    <div class="col-lg-6">@include('partials.transaction-list', ['title' => __('messages.recent_issues'), 'rows' => $recentIssues])</div>
</div>
@push('scripts')
<script>
(() => {
    const issueInput = document.getElementById('issueSearchInput');
    const issueId = document.getElementById('issueSearchId');
    const openIssueButton = document.getElementById('openIssueButton');
    const issueOptions = Array.from(document.querySelectorAll('#issueSearchOptionsList option'));

    if (issueInput && issueId && openIssueButton) {
        issueInput.addEventListener('input', () => {
            const option = issueOptions.find(option => option.value === issueInput.value);
            issueId.value = option ? option.dataset.id : '';
        });

        openIssueButton.addEventListener('click', () => {
            const option = issueOptions.find(option => option.value === issueInput.value);
            const id = issueId.value || (option ? option.dataset.id : '');
            if (id) window.location.href = `{{ url('/issues') }}/${id}/edit`;
        });
    }

    const inkInput = document.getElementById('dashboardInkSearchInput');
    const inkId = document.getElementById('dashboardInkSearchId');
    const openInkButton = document.getElementById('openInkButton');
    const inkOptions = Array.from(document.querySelectorAll('#dashboardInkOptionsList option'));

    if (inkInput && inkId && openInkButton) {
        inkInput.addEventListener('input', () => {
            const option = inkOptions.find(option => option.value === inkInput.value);
            inkId.value = option ? option.dataset.id : '';
        });

        openInkButton.addEventListener('click', () => {
            const option = inkOptions.find(option => option.value === inkInput.value);
            const id = inkId.value || (option ? option.dataset.id : '');
            if (id) window.location.href = `{{ route('reports.ink-movement') }}?ink_item_id=${id}`;
        });
    }
})();
</script>
@endpush
@endsection
