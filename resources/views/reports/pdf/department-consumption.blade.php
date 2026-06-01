<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <style>
        @include('reports.pdf.partials.styles')

        body { font-size: 12px; line-height: 1.6; }
        h2 { margin: 0 0 14px; font-size: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d9dee8; padding: 8px; text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}; }
        th { background: #eef2f7; text-align: center;}
    </style>
</head>
<body>
    @include('reports.pdf.partials.header', ['title' => __('messages.department_consumption_summary')])
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('messages.department') }}</th>
                <th>{{ __('messages.total_issued_inks') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $row)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $row->name }}</td>
                    <td style="text-align: center;">{{ $row->total_quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

