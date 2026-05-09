<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'created_by'
    ];

    // One activity has many updates
    public function updates()
    {
        return $this->hasMany(ActivityUpdate::class);
    }

    // Creator of the activity
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}