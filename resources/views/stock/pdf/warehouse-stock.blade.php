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
            margin: 0 0 8px;
            font-size: 20px;
            font-weight: bold;
        }

        .meta {
            margin-bottom: 14px;
            color: #4b5563;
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
    @include('reports.pdf.partials.header', ['title' => __('messages.warehouse_inventory_report')])
    <div class="meta">
        {{ __('messages.warehouse') }}: {{ $warehouse->name }}
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('messages.manufacturer') }}</th>
                <th>{{ __('messages.ink_code') }}</th>
                <th>{{ __('messages.color') }}</th>
                <th>{{ __('messages.total_input') }}</th>
                <th>{{ __('messages.total_output') }}</th>
                <th>{{ __('messages.current_quantity') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration}}</td>
                    <td>{{ $row->manufacturer ?? '-' }}</td>
                    <td>{{ $row->ink_code }}</td>
                    <td>{{ $row->color ?? '-' }}</td>
                    <td style="text-align: center;">{{ $row->total_supplied }}</td>
                    <td style="text-align: center;">{{ $row->total_issued }}</td>
                    <td style="text-align: center;">{{ $row->available_quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

