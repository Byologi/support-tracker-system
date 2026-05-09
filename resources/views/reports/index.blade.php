@extends('layouts.app')

@section('content')

<h1>Activity Reports</h1>

<a href="/dashboard" class="btn">← Dashboard</a>

<hr>

<div class="card">

    <form method="GET" action="{{ route('reports.index') }}">

        <label>Start Date</label>
        <input type="date" name="start_date">

        <br><br>

        <label>End Date</label>
        <input type="date" name="end_date">

        <br><br>

        <button class="btn">
            Generate Report
        </button>

    </form>

</div>

<hr>

<h2>Results</h2>

@forelse($updates as $update)

    <div class="card">

        <p>
            <strong>Activity:</strong>
            {{ $update->activity->title }}
        </p>

        <p>
            <strong>User:</strong>
            {{ $update->user->name }}
        </p>

        <p>
            <strong>Status:</strong>
            {{ strtoupper($update->status) }}
        </p>

        <p>
            <strong>Remark:</strong>
            {{ $update->remark }}
        </p>

        <p>
            <strong>Date:</strong>
            {{ $update->created_at->format('d M Y H:i') }}
        </p>

    </div>

@empty

    <p>No report data available.</p>

@endforelse

@endsection