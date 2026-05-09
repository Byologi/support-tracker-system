@extends('layouts.app')

@section('content')

<h1>Activity Details</h1>

<a href="/dashboard" class="btn">← Dashboard</a>

<hr>

<div class="card">

    <h2>{{ $activity->title }}</h2>

    <p>{{ $activity->description }}</p>

    <small>
        Created:
        {{ $activity->created_at->format('d M Y H:i') }}
    </small>

</div>

<hr>

<h2>Update Activity Status</h2>

<div class="card">

    <form method="POST" action="{{ route('updates.store') }}">

        @csrf

        <input
            type="hidden"
            name="activity_id"
            value="{{ $activity->id }}"
        >

        <label>Status</label>

        <select name="status" required>
            <option value="pending">Pending</option>
            <option value="done">Done</option>
        </select>

        <br><br>

        <label>Remark</label>

        <textarea
            name="remark"
            rows="4"
            placeholder="Add update remark..."
        ></textarea>

        <br><br>

        <button type="submit" class="btn">
            Submit Update
        </button>

    </form>

</div>

<hr>

<h2>Update History</h2>

@forelse($activity->updates as $update)

    <div class="card">

        <p>
            <strong>User:</strong>
            {{ $update->user->name }}
        </p>

        <p>
            <strong>Status:</strong>

            @if($update->status == 'done')
                <span style="color:green;">
                    DONE
                </span>
            @else
                <span style="color:orange;">
                    PENDING
                </span>
            @endif
        </p>

        <p>
            <strong>Remark:</strong>
            {{ $update->remark }}
        </p>

        <p>
            <strong>Updated At:</strong>
            {{ $update->created_at->format('d M Y H:i') }}
        </p>

    </div>

@empty

    <p>No updates yet.</p>

@endforelse

@endsection