<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    public const START = '09:00';
    public const MODES = ['office' => 'Kantor', 'wfh' => 'WFH', 'field' => 'Dinas luar'];

    protected $fillable = ['user_id', 'date', 'check_in', 'check_out', 'mode', 'late', 'note'];

    protected function casts(): array
    {
        return ['date' => \App\Casts\DateOnly::class, 'late' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function hhmm(?string $t): string
    {
        return $t ? substr($t, 0, 5) : '—';
    }

    /** Worked duration like "8j 15m", or null while still checked in. */
    public function duration(): ?string
    {
        if (! $this->check_out) {
            return null;
        }
        $m = intdiv(strtotime($this->check_out) - strtotime($this->check_in), 60);

        return intdiv($m, 60).'j '.str_pad($m % 60, 2, '0', STR_PAD_LEFT).'m';
    }
}
