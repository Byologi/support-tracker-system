@extends('layouts.app')

@section('content')

    <section class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
        <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Activities</h1>
        <p class="mt-2 text-sm text-slate-600">Track every request, keep updates visible, and close the loop fast.</p>
    </section>

    <section class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <div class="text-sm font-semibold text-slate-800">All Activities</div>
            <div class="text-xs text-slate-500">Review requests and keep progress moving.</div>
        </div>
        <a href="/activities/create" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Create Activity</a>
    </section>

    <section class="grid gap-7 lg:grid-cols-2">
        @forelse($activities as $activity)
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
                <h3 class="text-lg font-semibold text-slate-900">{{ $activity->title }}</h3>
                <p class="mt-2 text-sm text-slate-600">{{ $activity->description }}</p>
                <div class="mt-2 text-xs text-slate-500">Created by {{ $activity->creator->name ?? 'N/A' }}</div>
                <div>
                    <a href="/activities/{{ $activity->id }}" class="mt-3 inline-flex rounded-full border border-slate-900 px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-slate-900 hover:text-white">
                        View Details
                    </a>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-200 bg-white p-6 text-center text-sm text-slate-500">No activities yet. Create the first one.</div>
        @endforelse
    </section>

@endsection