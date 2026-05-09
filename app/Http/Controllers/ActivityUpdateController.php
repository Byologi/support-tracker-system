<?php

namespace App\Http\Controllers;

use App\Models\ActivityUpdate;
use Illuminate\Http\Request;

class ActivityUpdateController extends Controller
{
    // Store update (done / pending + remark)
    public function store(Request $request)
    {
        $request->validate([
            'activity_id' => 'required',
            'status' => 'required|in:pending,done',
        ]);

        ActivityUpdate::create([
            'activity_id' => $request->activity_id,
            'user_id' => auth()->id(),
            'status' => $request->status,
            'remark' => $request->remark,
        ]);

        return back();
    }
}