@extends('layouts.app')

@section('content')

    <section class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
        <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Activity Details</h1>
        <p class="mt-2 text-sm text-slate-600">Track progress and keep every update easy to scan.</p>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-900">{{ $activity->title }}</h2>
        <p class="mt-2 text-sm text-slate-600">{{ $activity->description }}</p>
        <div class="mt-2 text-xs text-slate-500">Created {{ $activity->created_at->format('d M Y H:i') }}</div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <div class="text-sm font-semibold text-slate-800">Update Status</div>
            <div class="text-xs text-slate-500">Set status and add a remark for handover.</div>
        </div>

        <form method="POST" action="{{ route('updates.store') }}" class="mt-4 space-y-4">
            @csrf
            <input type="hidden" name="activity_id" value="{{ $activity->id }}">

            <div>
                <label for="status" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</label>
                <select id="status" name="status" class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-blue-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-200" required>
                    <option value="pending">Pending</option>
                    <option value="done">Done</option>
                </select>
            </div>

            <div>
                <label for="remark" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Remark</label>
                <textarea id="remark" name="remark" class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-blue-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-200" rows="4" placeholder="Add a brief update..."></textarea>
            </div>

            <div>
                <button class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800" type="submit">Submit Update</button>
            </div>
        </form>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <div class="text-sm font-semibold text-slate-800">Updates</div>
            <div class="text-xs text-slate-500">Latest status changes and remarks.</div>
        </div>
        <div class="mt-4 space-y-3">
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
                <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 p-4 text-center text-sm text-slate-500">No updates yet.</div>
            @endforelse
        </div>
    </section>

@endsection