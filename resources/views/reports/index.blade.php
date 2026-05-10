@extends('layouts.app')

@section('content')

    <section class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
        <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Reports</h1>
        <p class="mt-2 text-sm text-slate-600">Filter updates and export a clean summary for leadership.</p>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <div class="text-sm font-semibold text-slate-800">Filter range</div>
            <div class="text-xs text-slate-500">Select a date window for reporting.</div>
        </div>
        <form method="GET" action="/reports" class="mt-4 grid gap-4 md:grid-cols-3">
            <div>
                <label for="start_date" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Start date</label>
                <input id="start_date" type="date" name="start_date" class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-blue-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>
            <div>
                <label for="end_date" class="text-xs font-semibold uppercase tracking-wide text-slate-500">End date</label>
                <input id="end_date" type="date" name="end_date" class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-blue-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>
            <div class="flex items-end">
                <button class="w-full rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800" type="submit">Filter</button>
            </div>
        </form>
    </section>

    <section class="grid gap-7 lg:grid-cols-2">
        @forelse($updates as $update)
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
                <h3 class="text-lg font-semibold text-slate-900">{{ $update->activity->title }}</h3>
                <div class="mt-1 text-xs text-slate-500">Updated by {{ $update->user->name }} ({{ $update->user->email }})</div>
                <span class="mt-2 inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide {{ $update->status === 'done' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                    {{ strtoupper($update->status) }}
                </span>
                <p class="mt-2 text-sm text-slate-700">{{ $update->remark }}</p>
                <div class="mt-2 text-xs text-slate-500">{{ $update->created_at->format('d M Y H:i') }}</div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-200 bg-white p-6 text-center text-sm text-slate-500">No updates found for the selected range.</div>
        @endforelse
    </section>

@endsection