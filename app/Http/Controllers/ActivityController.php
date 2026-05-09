<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    // Show all activities
    public function index()
    {
        $activities = Activity::with('updates.user')->latest()->get();
        return view('activities.index', compact('activities'));
    }

    // Show create form
    public function create()
    {
        return view('activities.create');
    }

    // Store new activity
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);

        Activity::create([
            'title' => $request->title,
            'description' => $request->description,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('activities.index');
    }

    // Show single activity
    public function show($id)
    {
        $activity = Activity::with('updates.user')->findOrFail($id);
        return view('activities.show', compact('activity'));
    }
}