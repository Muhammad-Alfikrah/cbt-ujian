<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#AA0F17">

        <title>{{ config('app.name', 'CBT Radiata') }}</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8 bg-gray-50">
            <div class="mb-5 text-center">
                <a href="/" class="inline-flex items-center justify-center bg-white rounded-2xl border border-gray-100 shadow-sm p-3">
                    <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" class="h-16 w-auto">
                </a>
            </div>

            <div class="w-full sm:max-w-md bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8">
                {{ $slot }}
            </div>

            <p class="mt-5 text-xs text-gray-400">{{ config('app.name') }}</p>
        </div>
    </body>
</html>