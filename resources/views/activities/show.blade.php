@extends('layouts.app')

@section('content')

<h2>{{ $activity->title }}</h2>

<p>{{ $activity->description }}</p>

<hr>

<h3>Add Update</h3>

<form method="POST" action="{{ route('updates.store') }}">
    @csrf

    <input type="hidden" name="activity_id" value="{{ $activity->id }}">

    <select name="status">
        <option value="pending">Pending</option>
        <option value="done">Done</option>
    </select>

    <br><br>

    <textarea name="remark" placeholder="Remark"></textarea>

    <br><br>

    <button class="btn">Submit Update</button>
</form>

<hr>

<h3>History</h3>

@foreach($activity->updates as $update)
    <p>
        {{ $update->user->name }} |
        {{ $update->status }} |
        {{ $update->remark }} |
        {{ $update->created_at }}
    </p>
@endforeach

@endsection