<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Support Tracker') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 text-slate-900 antialiased">
    <div class="mx-auto flex min-h-screen max-w-6xl flex-col gap-10 px-4 py-12">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-blue-600 to-cyan-400 shadow-sm"></div>
                <div class="text-lg font-semibold tracking-tight">Support Tracker</div>
            </div>

            <nav class="flex flex-wrap items-center gap-2">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="rounded-full bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-white hover:shadow-sm">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-full bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-white hover:shadow-sm">Log in</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-full bg-slate-900 px-3 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Register</a>
                        @endif
                    @endauth
                @endif
            </nav>
        </header>

        <section class="rounded-3xl border border-slate-200 bg-white p-10 shadow-sm">
            <h1 class="text-4xl font-semibold tracking-tight text-slate-900">Keep support work visible, fast, and accountable.</h1>
            <p class="mt-4 max-w-2xl text-sm text-slate-600">Support Tracker centralizes requests, updates, and reporting so teams stay aligned and work never falls through the cracks.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('login') }}" class="rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Get started</a>
                <a href="{{ route('register') }}" class="rounded-full border border-slate-900 px-5 py-2 text-sm font-semibold text-slate-900 transition hover:bg-slate-900 hover:text-white">Create account</a>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">Capture</span>
                <h3 class="mt-2 text-lg font-semibold text-slate-900">Log activities in seconds</h3>
                <p class="mt-2 text-sm text-slate-600">Standardize intake so every request starts with clear context.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">Update</span>
                <h3 class="mt-2 text-lg font-semibold text-slate-900">Share progress transparently</h3>
                <p class="mt-2 text-sm text-slate-600">Post status updates and remarks without losing the thread.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">Report</span>
                <h3 class="mt-2 text-lg font-semibold text-slate-900">Export polished summaries</h3>
                <p class="mt-2 text-sm text-slate-600">Filter by date and deliver leadership-ready reporting.</p>
            </div>
        </section>
    </div>
</body>
</html>
