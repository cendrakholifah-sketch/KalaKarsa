<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'proker_id',
        'title',
        'date',
        'start_time',
        'end_time',
        'category',
        'reminder_lead',
        'repeat_rule',
        'is_milestone',
        'is_completed',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date:Y-m-d',
            'is_milestone' => 'boolean',
            'is_completed' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function proker()
    {
        return $this->belongsTo(Proker::class);
    }
}
