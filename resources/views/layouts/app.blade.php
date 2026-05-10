<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Support Tracker</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-blue-50">
        <div class="mx-auto flex min-h-screen max-w-6xl flex-col gap-8 px-4 py-10">
            <header class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white/90 px-5 py-4 shadow-sm backdrop-blur">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-blue-600 to-cyan-400"></div>
                    <div>
                        <div class="text-lg font-semibold tracking-tight">Support Tracker</div>
                        <div class="text-xs text-slate-500">Welcome back, {{ auth()->user()->name ?? 'there' }}</div>
                    </div>
                </div>

                <nav class="flex flex-wrap items-center gap-2">
                    <a href="/dashboard" class="rounded-full px-3 py-2 text-sm font-semibold transition {{ request()->is('dashboard') ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-white hover:shadow-sm' }}">Dashboard</a>
                    <a href="/activities" class="rounded-full px-3 py-2 text-sm font-semibold transition {{ request()->is('activities') ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-white hover:shadow-sm' }}">Activities</a>
                    <a href="/activities/create" class="rounded-full px-3 py-2 text-sm font-semibold transition {{ request()->is('activities/create') ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-white hover:shadow-sm' }}">Create</a>
                    <a href="/reports" class="rounded-full px-3 py-2 text-sm font-semibold transition {{ request()->is('reports') ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-white hover:shadow-sm' }}">Reports</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-200" type="submit">Logout</button>
                    </form>
                </nav>
            </header>

            <main class="space-y-7">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
