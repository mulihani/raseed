@php
    $logoPath = public_path('images/system-logo.png');
    $hasLogo = file_exists($logoPath);
    $isRtl = app()->getLocale() === 'ar';
    $logoWidth = 99;
@endphp

<table class="pdf-report-header">
    <tr>
        @if($isRtl)
            <td class="pdf-report-meta" style="text-align: right;">
                <span class="pdf-report-meta-label">{{ __('messages.date') }}:</span> {{ now()->format('Y-m-d') }}
                <br>
                <span class="pdf-report-meta-label">{{ __('messages.time') }}:</span> {{ now()->format('H:i') }}
            </td>
            <td class="pdf-report-logo" style="text-align: left;">
                @if($hasLogo)
                    <img src="{{ $logoPath }}" width="{{ $logoWidth }}" style="width: {{ $logoWidth }}px; height: auto;" alt="{{ __('messages.app_name') }}">
                @endif
            </td>
        @else
            <td class="pdf-report-meta" style="text-align: left;">
                <span class="pdf-report-meta-label">{{ __('messages.date') }}:</span> {{ now()->format('Y-m-d') }}
                <br>
                <span class="pdf-report-meta-label">{{ __('messages.time') }}:</span> {{ now()->format('H:i') }}
            </td>
            <td class="pdf-report-logo" style="text-align: right;">
                @if($hasLogo)
                    <img src="{{ $logoPath }}" width="{{ $logoWidth }}" style="width: {{ $logoWidth }}px; height: auto;" alt="{{ __('messages.app_name') }}">
                @endif
            </td>
        @endif
    </tr>
</table>

<hr class="pdf-report-divider">
<h1 class="pdf-report-title">{{ $title }}</h1>
