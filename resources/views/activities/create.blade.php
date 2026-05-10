@extends('layouts.app')

@section('content')

    <section class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
        <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Create Activity</h1>
        <p class="mt-2 text-sm text-slate-600">Capture the request with clarity and keep everyone aligned.</p>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('activities.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="title" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Title</label>
                <input id="title" type="text" name="title" class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-blue-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-200" required>
            </div>

            <div>
                <label for="description" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description</label>
                <textarea id="description" name="description" class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-blue-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-200" rows="4"></textarea>
            </div>

            <div>
                <button class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800" type="submit">Create Activity</button>
            </div>
        </form>
    </section>

@endsection