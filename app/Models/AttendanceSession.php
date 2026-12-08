<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttendanceSession extends Model
{
    use SoftDeletes;

    public $timestamps = false;

    protected $table = 'tb_attendance_sessions';

    protected $fillable = [
        'activity_type',
        'activity_points',
        'session_name',
        'date',
        'location',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'activity_points' => 'integer',
        ];
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'session_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return array<string, int>
     */
    public static function defaultActivityTypes(): array
    {
        return [
            'Latihan Rutin' => 10,
            'Diklat / Pelantikan' => 25,
            'Tugas UKS / Upacara' => 15,
            'Bakti Sosial / Donor Darah' => 20,
        ];
    }
}
