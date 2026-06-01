<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <style>
        @include('reports.pdf.partials.styles')

        body { font-size: 10px; line-height: 1.5; }
        h2 { margin: 0 0 14px; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d9dee8; padding: 6px; text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}; }
        th { background: #eef2f7; text-align: center; }
    </style>
</head>
<body>
    @include('reports.pdf.partials.header', ['title' => __('messages.department_issues_detail')])
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('messages.date') }}</th>
                <th>{{ __('messages.request_number') }}</th>
                <th>{{ __('messages.department') }}</th>
                <th>{{ __('messages.ink_code') }}</th>
                <th>{{ __('messages.manufacturer') }}</th>
                <th>{{ __('messages.color') }}</th>
                <th>{{ __('messages.quantity') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $row)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td style="text-align: center;">{{ $row->issue?->issue_date?->format('Y-m-d') }}</td>
                    <td style="text-align: center;">{{ $row->issue?->request_number }}</td>
                    <td>{{ $row->issue?->department?->name }}</td>
                    <td style="text-align: center;">{{ $row->inkItem?->ink_code }}</td>
                    <td style="text-align: center;">{{ $row->inkItem?->manufacturer }}</td>
                    <td>{{ $row->inkItem?->color }}</td>
                    <td style="text-align: center;">{{ $row->quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

