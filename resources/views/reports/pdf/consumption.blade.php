<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <style>
        @include('reports.pdf.partials.styles')

        body {
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td,
        th {
            border: 1px solid #ddd;
            padding: 6px;
        }

        th {
            background: #f1f5f9;
            text-align: center;
        }
    </style>
</head>
<body>
    @include('reports.pdf.partials.header', ['title' => __('messages.consumption_report')])

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('messages.ink_code') }}</th>
                <th>{{ __('messages.manufacturer') }}</th>
                <th>{{ __('messages.total_quantity') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $row)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $row->inkItem->ink_code }}</td>
                    <td>{{ $row->inkItem->manufacturer }}</td>
                    <td>{{ $row->total_quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
