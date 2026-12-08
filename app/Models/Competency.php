<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Competency extends Model
{
    public $timestamps = false;

    protected $table = 'ms_competencies';

    protected $fillable = [
        'material_id',
        'competency_name',
        'standard_score',
    ];

    protected function casts(): array
    {
        return [
            'standard_score' => 'integer',
        ];
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class, 'material_id');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class, 'competency_id');
    }
}
