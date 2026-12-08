<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialAttachment extends Model
{
    public $timestamps = false;

    protected $table = 'tb_material_attachments';

    protected $fillable = [
        'material_id',
        'file_type',
        'file_path',
        'description',
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class, 'material_id');
    }

    public static function fileTypeOptions(): array
    {
        return [
            'pdf' => 'PDF',
            'image' => 'Gambar',
            'video' => 'Video',
            'document' => 'Dokumen',
            'link' => 'Tautan',
        ];
    }

    public function fileTypeLabel(): string
    {
        if ($this->isGoogleDriveLink()) {
            return 'Google Drive';
        }

        return self::fileTypeOptions()[$this->file_type] ?? strtoupper($this->file_type);
    }

    public function isGoogleDriveLink(): bool
    {
        $path = strtolower((string) $this->file_path);

        return str_contains($path, 'drive.google.com') || str_contains($path, 'docs.google.com');
    }

    public function isPdf(): bool
    {
        return $this->file_type === 'pdf' || str_ends_with(strtolower((string) $this->file_path), '.pdf');
    }

    public function resolvedUrl(): ?string
    {
        $path = trim((string) $this->file_path);
        if ($path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    public function actionLabel(): string
    {
        if ($this->isGoogleDriveLink()) {
            return 'Buka Google Drive';
        }

        if ($this->isPdf()) {
            return 'Buka PDF';
        }

        return 'Buka Tautan';
    }
}
