<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assessment extends Model
{
    use SoftDeletes;

    public $timestamps = false;

    protected $table = 'tb_assessments';

    protected $fillable = [
        'user_id',
        'competency_id',
        'score',
        'grade_predicate',
        'feedback',
        'assessed_by',
        'date',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function competency(): BelongsTo
    {
        return $this->belongsTo(Competency::class, 'competency_id');
    }

    public function assessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessed_by');
    }

    public static function calculatePredicate(int $score): string
    {
        return match (true) {
            $score >= 90 => 'Sangat Baik',
            $score >= 80 => 'Baik',
            $score >= 75 => 'Cukup',
            default => 'Perlu Bimbingan',
        };
    }
}
