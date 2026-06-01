<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-bs-theme="{{ session('theme', 'light') }}">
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
    <link rel="icon" type="image/x-icon" href="{{asset('images/favicon.ico')}}">
    <style>
        body { background: #f5f7fb; }
        .app-shell { min-height: 100vh; display: grid; grid-template-columns: 280px 1fr; }
        .sidebar { background: #18202f; color: #dbe4f0; }
        .sidebar a { color: #dbe4f0; text-decoration: none; border-radius: .5rem; padding: .65rem .8rem; display: flex; gap: .65rem; align-items: center; font-size: 1.10rem; }
        .sidebar a:hover, .sidebar .active { background: #2a3650; color: #fff; }
        .app-logo { display: block; max-width: 100%; height: 80px; object-fit: contain; object-position: center; }
        .header-logo { display: block; width: 96px; height: 36px; object-fit: contain; object-position: center; }
        .content { min-width: 0; }
        .stat-card { border: 0; border-radius: .5rem; box-shadow: 0 .5rem 1.5rem rgba(18, 38, 63, .06); }
        @media (max-width: 991px) { .app-shell { grid-template-columns: 1fr; } .sidebar { position: static; } }
    </style>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar p-3">
        <div class="mb-1 text-center">
            @if(file_exists(public_path('images/system-logo-lite.png')))
                <img src="{{ asset('images/system-logo-lite.png') }}" alt="{{ __('messages.app_name') }}" class="app-logo mx-auto">
            @else
                <div class="h5 fw-bold">{{ __('messages.app_name') }}</div>
            @endif
        </div>
        <nav class="d-grid ">
            <a href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i>{{ __('messages.dashboard') }}</a>
            @can('manage ink items')<a href="{{ route('ink-items.index') }}"><i class="bi bi-droplet-half"></i>{{ __('messages.ink_items') }}</a>@endcan
            @can('manage warehouses')<a href="{{ route('warehouses.index') }}"><i class="bi bi-buildings"></i>{{ __('messages.warehouses') }}</a>@endcan
            @can('manage departments')<a href="{{ route('departments.index') }}"><i class="bi bi-diagram-3"></i>{{ __('messages.departments') }}</a>@endcan
            @can('view reports')<a href="{{ route('stock.index') }}"><i class="bi bi-archive"></i>{{ __('messages.stock') }}</a>@endcan
            @can('view reports')<a href="{{ route('stock-alerts.index') }}"><i class="bi bi-exclamation-triangle"></i>{{ __('messages.stock_alerts') }}</a>@endcan
            @can('stock supply')<a href="{{ route('transfers.index') }}"><i class="bi bi-arrow-left-right"></i>{{ __('messages.stock_transfer') }}</a>@endcan
            @can('stock supply')<a href="{{ route('supplies.index') }}"><i class="bi bi-box-arrow-in-down"></i>{{ __('messages.supplies') }}</a>@endcan
            @can('stock issue')<a href="{{ route('issues.index') }}"><i class="bi bi-box-arrow-up"></i>{{ __('messages.issues') }}</a>@endcan
            @can('view reports')<a href="{{ route('reports.inventory') }}"><i class="bi bi-file-earmark-bar-graph"></i>{{ __('messages.reports') }}</a>@endcan
            @can('manage users')<a href="{{ route('users.index') }}"><i class="bi bi-people"></i>{{ __('messages.users') }}</a>@endcan
            @can('manage roles')<a href="{{ route('roles.index') }}"><i class="bi bi-shield-lock"></i>{{ __('messages.roles') }}</a>@endcan
            @can('view audit logs')<a href="{{ route('audit.index') }}"><i class="bi bi-clock-history"></i>{{ __('messages.audit_logs') }}</a>@endcan
        </nav>
    </aside>
    <main class="content">
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
            <div class="fw-semibold">@yield('title', __('messages.dashboard'))</div>
            <div class="d-flex align-items-center gap-2">
                <a class="btn btn-sm btn-outline-secondary" href="?lang={{ app()->getLocale() === 'ar' ? 'en' : 'ar' }}">{{ app()->getLocale() === 'ar' ? 'EN' : 'AR' }}</a>
                <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-person"></i> {{  auth()->user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-danger">{{ __('messages.logout') }}</button></form>
            </div>
        </header>
        <section class="p-4">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
            @yield('content')
            {{ $slot ?? '' }}
        </section>
    </main>
</div>
@stack('scripts')
</body>
</html>
