<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityUpdate;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $updates = [];

        if ($request->start_date && $request->end_date) {

            $updates = ActivityUpdate::with(['activity', 'user'])
                ->whereBetween('created_at', [
                    $request->start_date,
                    $request->end_date
                ])
                ->latest()
                ->get();
        }

        return view('reports.index', compact('updates'));
    }
}