<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SleepJournal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'sleep_time',
        'wake_time',
        'duration_hours',
        'duration_minutes',
        'quality',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'sleep_time' => 'datetime:H:i',
        'wake_time' => 'datetime:H:i',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
