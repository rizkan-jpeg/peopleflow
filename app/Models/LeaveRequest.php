<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;

class LeaveRequest extends Model
{
    public const TYPES = ['annual' => 'Cuti tahunan', 'sick' => 'Sakit', 'permit' => 'Izin', 'unpaid' => 'Cuti tanpa gaji'];
    public const STATUSES = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'cancelled' => 'Dibatalkan'];
    public const TONES = ['pending' => 'warn', 'approved' => 'ok', 'rejected' => 'danger', 'cancelled' => 'neutral'];
    public const ACTIVE = ['pending', 'approved'];

    protected $fillable = ['user_id', 'type', 'start_date', 'end_date', 'days', 'reason', 'status', 'reviewer_id', 'reviewed_at', 'review_note', 'created_at'];

    protected function casts(): array
    {
        return ['start_date' => \App\Casts\DateOnly::class, 'end_date' => \App\Casts\DateOnly::class, 'reviewed_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    /** Monday–Friday days in the range. */
    public static function workdays(Carbon $start, Carbon $end): int
    {
        return collect(CarbonPeriod::create($start, $end))->reject(fn ($d) => $d->isWeekend())->count();
    }

    public function covers(Carbon $date): bool
    {
        return $date->betweenIncluded($this->start_date, $this->end_date);
    }

    public function rangeLabel(): string
    {
        return $this->start_date->equalTo($this->end_date)
            ? $this->start_date->translatedFormat('j M Y')
            : $this->start_date->translatedFormat('j M').' – '.$this->end_date->translatedFormat('j M Y');
    }
}
