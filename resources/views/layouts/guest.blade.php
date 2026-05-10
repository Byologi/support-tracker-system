<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 text-slate-900 antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12">
            <a href="/" class="h-14 w-14 rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-400 shadow-sm" aria-label="Support Tracker home"></a>
            <h1 class="mt-4 text-lg font-semibold">Support Tracker</h1>

            <div class="mt-6 w-full max-w-md rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
