@extends('layouts.app')

@section('content')

<h2>Create Activity</h2>

<form method="POST" action="{{ route('activities.store') }}">
    @csrf

    <input type="text" name="title" placeholder="Title" required>
    <br><br>

    <textarea name="description" placeholder="Description"></textarea>
    <br><br>

    <button type="submit" class="btn">Save</button>
</form>

@endsection