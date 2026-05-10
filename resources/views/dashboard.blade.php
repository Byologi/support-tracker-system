@extends('layouts.app')

@section('content')

    <section class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
        <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Dashboard</h1>
        <p class="mt-2 text-sm text-slate-600">Daily handover view of all activities and updates logged today.</p>
    </section>

    @php
        $updatesToday = $activities->flatMap(fn ($activity) => $activity->updates);
        $pendingToday = $updatesToday->where('status', 'pending')->count();
        $doneToday = $updatesToday->where('status', 'done')->count();
        $latestUpdate = $updatesToday->sortByDesc('created_at')->first();
    @endphp

    <section class="grid gap-7 lg:grid-cols-[2fr_1fr]">
        <div class="space-y-7">
            @forelse($activities as $activity)
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">{{ $activity->title }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $activity->description }}</p>
                    </div>
                    <div class="text-xs text-slate-500">Created by {{ $activity->creator->name ?? 'N/A' }}</div>

                    <div>
                        <div class="text-sm font-semibold text-slate-800">Updates</div>
                        <div class="text-xs text-slate-500">Latest activity updates for today.</div>
                    </div>

                    <div class="space-y-3">
                        @forelse($activity->updates as $update)
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                                    <span>{{ $update->user->name }} ({{ $update->user->email }})</span>
                                    <span>{{ $update->created_at->format('d M Y H:i') }}</span>
                                </div>
                                <span class="mt-2 inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide {{ $update->status === 'done' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ strtoupper($update->status) }}
                                </span>
                                <p class="mt-2 text-sm text-slate-700">{{ $update->remark }}</p>
                            </div>
                        @empty
                            <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 p-4 text-center text-sm text-slate-500">No updates recorded yet.</div>
                        @endforelse
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-200 bg-white p-6 text-center text-sm text-slate-500">No activities were updated today.</div>
            @endforelse
        </div>

        <aside class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-sm font-semibold text-slate-800">Today’s Summary</div>
                <div class="mt-4 space-y-4">
                    <div>
                        <div class="text-xs uppercase tracking-wide text-slate-500">Activities Updated</div>
                        <div class="text-2xl font-semibold text-slate-900">{{ $activities->count() }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                            <div class="text-xs uppercase tracking-wide text-slate-500">Pending</div>
                            <div class="text-lg font-semibold text-slate-900">{{ $pendingToday }}</div>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                            <div class="text-xs uppercase tracking-wide text-slate-500">Done</div>
                            <div class="text-lg font-semibold text-slate-900">{{ $doneToday }}</div>
                        </div>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-wide text-slate-500">Last Update</div>
                        <div class="text-sm text-slate-700">
                            {{ $latestUpdate ? $latestUpdate->created_at->format('d M Y H:i') : 'No updates yet' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-sm font-semibold text-slate-800">Handover Tips</div>
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    <li>Capture pending items with clear remarks.</li>
                    <li>Update before shift end for visibility.</li>
                    <li>Use reports for audit-ready summaries.</li>
                </ul>
            </div>
        </aside>
    </section>

@endsection