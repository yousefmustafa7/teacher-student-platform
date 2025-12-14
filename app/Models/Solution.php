<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solution extends Model
{
    use HasFactory;

    protected $fillable = [
        'content',
        'points',
        'evaluated_at',
        'task_id',
        'user_id',
    ];

    protected $casts = [
        'evaluated_at' => 'datetime',
    ];

    // Relationships
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isEvaluated()
    {
        return !is_null($this->evaluated_at);
    }
} 