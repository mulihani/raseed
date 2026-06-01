<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <style>
        @include('reports.pdf.partials.styles')

        body { font-size: 10px; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #d9dee8; padding: 6px; vertical-align: middle; text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}; }
        th { background: #eef2f7; font-weight: bold; text-align: center; }
    </style>
</head>
<body>
    @include('reports.pdf.partials.header', ['title' => __('messages.issue_transactions')])

    <table>
        <tbody>
            <tr>
                <th>{{ __('messages.ink_code') }}</th>
                <td>{{ $selectedInk->ink_code }}</td>
                <th>{{ __('messages.manufacturer') }}</th>
                <td>{{ $selectedInk->manufacturer }}</td>
            </tr>
            <tr>
                <th>{{ __('messages.color') }}</th>
                <td>{{ $selectedInk->color }}</td>
                <th>{{ __('messages.minimum_stock_alert') }}</th>
                <td>{{ $selectedInk->minimum_stock_alert }}</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('messages.date') }}</th>
                <th>{{ __('messages.request_number') }}</th>
                <th>{{ __('messages.ink_code') }}</th>
                <th>{{ __('messages.warehouse') }}</th>
                <th>{{ __('messages.department') }}</th>
                <th>{{ __('messages.quantity') }}</th>
                <th>{{ __('messages.user') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($issues as $item)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td style="text-align: center;">{{ $item->issue->issue_date?->format('Y-m-d') }}</td>
                    <td style="text-align: center;">{{ $item->issue->request_number }}</td>
                    <td style="text-align: center;">{{ $item->inkItem->ink_code }}</td>
                    <td>{{ $item->issue->warehouse?->name }}</td>
                    <td>{{ $item->issue->department?->name }}</td>
                    <td style="text-align: center;">{{ $item->quantity }}</td>
                    <td>{{ $item->issue?->actor_name }}</td>
                </tr>
            @empty
                <tr><td colspan="8">{{ __('messages.no_records') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
