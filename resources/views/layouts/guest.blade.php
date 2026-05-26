<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'VoltShare') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans text-grid-900 antialiased bg-gradient-to-br from-grid-50 via-volt-50 to-solar-50">
    <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10">
        <div class="mb-6">
            <x-voltshare.brand class="scale-110" />
        </div>

        <div class="w-full sm:max-w-md card-pad">
            {{ $slot }}
        </div>

        <p class="mt-6 text-xs text-grid-500">
            &copy; {{ date('Y') }} VoltShare — Energi bersih, milik bersama.
        </p>
    </div>
</body>
</html>
