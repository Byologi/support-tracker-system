<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityUpdate extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'user_id',
        'status',
        'remark'
    ];

    // Each update belongs to an activity
    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    // Each update belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}