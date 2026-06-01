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

        .empty-stock td {
            background: #fde8e8;
        }
    </style>
</head>
<body>
    @include('reports.pdf.partials.header', ['title' => __('messages.ink_items')])

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('messages.ink_code') }}</th>
                <th>{{ __('messages.manufacturer') }}</th>
                <th>{{ __('messages.color') }}</th>
                <th>{{ __('messages.current_quantity') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr class="{{ $row->available_quantity <= 0 ? 'empty-stock' : '' }}">
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $row->ink_code }}</td>
                    <td>{{ $row->manufacturer ?? '-' }}</td>
                    <td>{{ $row->color ?? '-' }}</td>
                    <td style="text-align: center;">{{ $row->available_quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
