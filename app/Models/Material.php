<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use SoftDeletes;

    protected $table = 'ms_materials';

    protected $fillable = [
        'parent_id',
        'material_code',
        'title',
        'content',
        'sort_order',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function scopeRoots(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    public function scopeSubMaterials(Builder $query): Builder
    {
        return $query->whereNotNull('parent_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(MaterialAttachment::class, 'material_id');
    }

    public function readingProgress(): HasMany
    {
        return $this->hasMany(ReadingProgress::class, 'material_id');
    }

    public function competencies(): HasMany
    {
        return $this->hasMany(Competency::class, 'material_id');
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class, 'material_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
