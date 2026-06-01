<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <style>
        @include('reports.pdf.partials.styles')

        body { font-size: 11px; line-height: 1.5; }
        h2 { margin: 0 0 14px; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d9dee8; padding: 7px; text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};}
        th { background: #eef2f7; text-align: center;}
    </style>
</head>
<body>
    @include('reports.pdf.partials.header', ['title' => __('messages.stock_alerts')])
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('messages.warehouse') }}</th>
                <th>{{ __('messages.ink_code') }}</th>
                <th>{{ __('messages.manufacturer') }}</th>
                <th>{{ __('messages.quantity') }}</th>
                <th>{{ __('messages.minimum_stock_alert') }}</th>
                <th>{{ __('messages.status') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $row)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $row->warehouse->name }}</td>
                    <td>{{ $row->ink_item->ink_code }}</td>
                    <td>{{ $row->ink_item->manufacturer }}</td>
                    <td style="text-align: center;">{{ $row->quantity }}</td>
                    <td style="text-align: center;">{{ $row->ink_item->minimum_stock_alert }}</td>
                    <td style="text-align: center;">{{ $row->quantity === 0 ? __('messages.expired') : __('messages.near_expiry') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

