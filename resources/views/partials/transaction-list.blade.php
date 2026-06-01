<div class="card stat-card h-100">
    <div class="card-header bg-white fw-semibold">{{ $title }}</div>
    <div class="list-group list-group-flush">
        @forelse($rows as $row)
            <div class="list-group-item">
                <div class="fw-semibold">{{ $row->warehouse->name ?? '' }}</div>
                <div class="small text-muted">{{ ($row->supply_date ?? $row->issue_date)?->format('Y-m-d') }} - {{ $row->actor_name }}</div>
            </div>
        @empty
            <div class="list-group-item text-muted">{{ __('messages.no_records') }}</div>
        @endforelse
    </div>
</div>
