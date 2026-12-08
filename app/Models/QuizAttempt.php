<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizAttempt extends Model
{
    public $timestamps = false;

    protected $table = 'tb_quiz_attempts';

    protected $fillable = [
        'quiz_id',
        'user_id',
        'status',
        'answered_count',
        'total_score',
        'started_at',
        'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'answered_count' => 'integer',
            'total_score' => 'integer',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class, 'attempt_id');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'in_progress' => 'Mengerjakan',
            'completed' => 'Selesai',
            'timed_out' => 'Waktu Habis',
            default => $this->status,
        };
    }
}
