@extends('layouts.app')

@section('content')

<h2>Activities Dashboard</h2>

<a href="{{ route('activities.create') }}" class="btn">+ Create Activity</a>

<hr>

@foreach($activities as $activity)
    <div class="card">
        <h3>{{ $activity->title }}</h3>
        <p>{{ $activity->description }}</p>

        <small>Created by: {{ $activity->creator->name ?? 'N/A' }}</small>

        <hr>

        <h4>Updates</h4>

        @foreach($activity->updates as $update)
            <p>
                <b>{{ $update->user->name }}</b> |
                {{ $update->status }} |
                {{ $update->remark }} |
                {{ $update->created_at }}
            </p>
        @endforeach
    </div>
@endforeach

@endsection