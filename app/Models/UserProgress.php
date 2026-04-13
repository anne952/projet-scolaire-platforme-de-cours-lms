<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProgress extends Model
{
    use HasFactory;

    protected $table = 'user_progress';

    protected $fillable = [
        'user_id',
        'course_id',
        'progress',
        'pages_viewed',
        'last_page',
        'quiz_passed',
        'completed',
    ];

    protected $casts = [
        'pages_viewed' => 'integer',
        'progress' => 'integer',
        'last_page' => 'integer',
        'quiz_passed' => 'boolean',
        'completed' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
