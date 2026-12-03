@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? config('app.name', 'PINJAMbarang').' — '.$title : config('app.name', 'PINJAMbarang') }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
<<<<<<< HEAD
=======
        [data-notif-menu][hidden] { display: none; }
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        @media (max-width: 768px) {
            .app-shell.sidebar-open .sidebar { transform: translateX(0); }
            .sidebar-overlay { position: fixed; inset: 0; background: rgb(0 0 0 / .4); z-index: 35; }
        }
    </style>
</head>
<body>
    <div class="app-shell" id="app-shell">
        {{ $slot }}
    </div>
    <div class="sidebar-overlay" id="sidebar-overlay" hidden></div>
    @stack('scripts')
</body>
</html>
