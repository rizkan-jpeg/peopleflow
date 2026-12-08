<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'employee_no',
        'department',
        'position',
        'joined_at',
        'leave_quota',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'joined_at' => 'date',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function homeRoute(): string
    {
        return $this->isAdmin() ? 'admin.dashboard' : 'dashboard';
    }

    public function attendances(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Attendance::class);
    }

    public function leaveRequests(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\LeaveRequest::class);
    }

    /** Annual-leave days used (approved + pending) in the given year. */
    public function annualLeaveUsed(?int $year = null, ?int $ignore = null): int
    {
        $year ??= now()->year;

        return (int) $this->leaveRequests()->where('type', 'annual')->whereIn('status', \App\Models\LeaveRequest::ACTIVE)
            ->whereYear('start_date', $year)->when($ignore, fn ($q) => $q->whereKeyNot($ignore))->sum('days');
    }

    public function annualLeaveLeft(?int $year = null): int
    {
        return max(0, $this->leave_quota - $this->annualLeaveUsed($year));
    }
}
