@php
    $reportLinks = [
        ['route' => 'reports.inventory', 'label' => __('messages.inventory_report')],
        ['route' => 'reports.ink-movement', 'label' => __('messages.ink_movement_report')],
        ['route' => 'reports.consumption', 'label' => __('messages.consumption_report')],
        ['route' => 'reports.department-consumption', 'label' => __('messages.department_consumption_summary')],
        ['route' => 'reports.department-issues', 'label' => __('messages.department_issues_detail')],
    ];
@endphp

<div class="mb-3 d-flex gap-2 flex-wrap">
    @foreach($reportLinks as $link)
        <a href="{{ route($link['route']) }}" class="btn btn-sm {{ request()->routeIs($link['route']) ? 'btn-primary' : 'btn-outline-secondary' }}">
            {{ $link['label'] }}
        </a>
    @endforeach
    @isset($pdfRoute)
        <a href="{{ route($pdfRoute, array_merge(request()->query(), ['pdf' => 1])) }}" class="btn btn-danger btn-sm">
            <i class="bi bi-filetype-pdf"></i> {{ __('messages.pdf') }}
        </a>
    @endisset
</div>
