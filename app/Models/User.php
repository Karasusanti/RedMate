<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'ms_users';

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'grade_class',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function materialsCreated(): HasMany
    {
        return $this->hasMany(Material::class, 'created_by');
    }

    public function readingProgress(): HasMany
    {
        return $this->hasMany(ReadingProgress::class, 'user_id');
    }

    public function quizzesCreated(): HasMany
    {
        return $this->hasMany(Quiz::class, 'created_by');
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class, 'user_id');
    }

    public function attendanceSessionsCreated(): HasMany
    {
        return $this->hasMany(AttendanceSession::class, 'created_by');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'user_id');
    }

    public function dutySchedules(): HasMany
    {
        return $this->hasMany(DutySchedule::class, 'user_id');
    }

    public function dutySchedulesCreated(): HasMany
    {
        return $this->hasMany(DutySchedule::class, 'created_by');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class, 'user_id');
    }

    public function assessmentsGiven(): HasMany
    {
        return $this->hasMany(Assessment::class, 'assessed_by');
    }

    public function displayName(): string
    {
        return $this->username;
    }

    public function isPelatih(): bool
    {
        return $this->role === 'pelatih';
    }

    public function isMurid(): bool
    {
        return $this->role === 'murid';
    }

    public function isGuestRole(): bool
    {
        return $this->role === 'guest';
    }
}
