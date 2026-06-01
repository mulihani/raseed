<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <style>
        @include('reports.pdf.partials.styles')

        body {
            font-size: 12px;
            line-height: 1.6;
        }

        h2 {
            margin: 0 0 14px;
            font-size: 20px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #d9dee8;
            padding: 8px;
            vertical-align: middle;
            text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
        }

        th {
            background: #eef2f7;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>
    @include('reports.pdf.partials.header', ['title' => __('messages.inventory_report')])

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('messages.warehouse') }}</th>
                <th>{{ __('messages.ink_code') }}</th>
                <th>{{ __('messages.current_quantity') }}</th>
                <th>{{ __('messages.status') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $row->warehouse->name }}</td>
                    <td>{{ $row->ink_item->ink_code }}</td>
                    <td style="text-align: center;">{{ $row->quantity }}</td>
                    <td style="text-align: center;">{{ $row->is_low ? __('messages.low_stock') : __('messages.available') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

