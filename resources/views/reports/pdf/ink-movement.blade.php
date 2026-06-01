<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <style>
        @include('reports.pdf.partials.styles')

        body {
            font-size: 11px;
            line-height: 1.6;
        }
        h2, h3 { margin: 0 0 12px; font-weight: bold; }
        h3 { margin-top: 18px; font-size: 15px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td {
            border: 1px solid #d9dee8;
            padding: 7px;
            vertical-align: middle;
            text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
        }
        th { background: #eef2f7; font-weight: bold;  text-align: center;}
        .summary td { font-weight: bold; }
    </style>
</head>
<body>
    @include('reports.pdf.partials.header', ['title' => __('messages.ink_movement_report')])

    @if($selectedInk)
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
    @endif

    <table class="summary">
        <tbody>
            <tr>
                <td>{{ __('messages.total_supplied') }}: {{ $totals['supplied'] }}</td>
                <td>{{ __('messages.total_issued') }}: {{ $totals['issued'] }}</td>
                <td>{{ __('messages.net_quantity') }}: {{ $totals['net'] }}</td>
            </tr>
        </tbody>
    </table>

    <h3>{{ __('messages.supply_transactions') }}</h3>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('messages.date') }}</th>
                <th>{{ __('messages.ink_code') }}</th>
                <th>{{ __('messages.warehouse') }}</th>
                <th>{{ __('messages.quantity') }}</th>
                <th>{{ __('messages.user') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($supplies as $item)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td style="text-align: center;">{{ $item->supply->supply_date?->format('Y-m-d') }}</td>
                    <td style="text-align: center;">{{ $item->inkItem->ink_code }}</td>
                    <td>{{ $item->supply->warehouse?->name }}</td>
                    <td style="text-align: center;">{{ $item->quantity }}</td>
                    <td>{{ $item->supply?->actor_name }}</td>
                </tr>
            @empty
                <tr><td colspan="6">{{ __('messages.no_records') }}</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>{{ __('messages.issue_transactions') }}</h3>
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

