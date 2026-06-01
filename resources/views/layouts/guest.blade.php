<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', __('messages.app_name')) }}</title>
    @if(app()->getLocale() === 'ar')
        @vite(['resources/css/app-rtl.css', 'resources/js/app.js'])
    @else
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        body { min-height: 100vh; background: #eef2f7; display: grid; place-items: center; }
        .auth-language-switch { position: fixed; top: 1rem; inset-inline-end: 1rem; display: flex; gap: .35rem; }
        .auth-language-switch .btn { min-width: 46px; }
        .auth-card { width: min(100%, 430px); border: 0; border-radius: .75rem; box-shadow: 0 1rem 3rem rgba(18, 38, 63, .12); }
        .auth-logo { display: block; max-width: 100%; height: 95px; object-fit: contain; object-position: center; }
        label { font-weight: 600; margin-bottom: .35rem; }
        input[type=email], input[type=password], input[type=text] { display: block; width: 100%; padding: .6rem .75rem; border: 1px solid #ced4da; border-radius: .375rem; }
        button, .btn { border-radius: .375rem; }
    </style>
</head>
<body>
    <div class="auth-language-switch" aria-label="{{ __('messages.language') }}">
        <a href="{{ request()->fullUrlWithQuery(['lang' => 'ar']) }}" class="btn btn-sm {{ app()->getLocale() === 'ar' ? 'btn-primary' : 'btn-outline-primary' }}">
            {{ __('messages.arabic') }}
        </a>
        <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}" class="btn btn-sm {{ app()->getLocale() === 'en' ? 'btn-primary' : 'btn-outline-primary' }}">
            {{ __('messages.english') }}
        </a>
    </div>

    <main class="auth-card card">
        <div class="card-body p-4">
            <div class="mb-4 text-center">
                @if(file_exists(public_path('images/system-logo.png')))
                    <img src="{{ asset('images/system-logo.png') }}" alt="{{ __('messages.app_name') }}" class="auth-logo mx-auto">
                @else
                    <h1 class="h4 mb-0">{{ __('messages.app_name') }}</h1>
                @endif
            </div>
            {{ $slot }}
        </div>
    </main>
</body>
</html>
