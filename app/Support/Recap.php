<?php

namespace App\Support;

use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;

/** Monthly attendance summary: workdays counted up to today. */
class Recap
{
    public static function forUser(User $user, Carbon $month): array
    {
        $from = $month->copy()->startOfMonth();
        $to = $month->copy()->endOfMonth()->min(today());
        $workdays = $to->lt($from) ? collect() : collect(CarbonPeriod::create($from, $to))->reject(fn ($d) => $d->isWeekend());
        $att = $user->attendances()->whereBetween('date', [$from->toDateString(), $month->copy()->endOfMonth()->toDateString()])->get();
        $leaves = $user->leaveRequests()->where('status', 'approved')->whereDate('start_date', '<=', $to)->whereDate('end_date', '>=', $from)->get();
        $present = $att->pluck('date')->map->toDateString()->all();
        $leaveDays = $workdays->filter(fn ($d) => ! in_array($d->toDateString(), $present) && $leaves->contains(fn (LeaveRequest $l) => $l->covers($d)))->count();
        // Today is not counted as absent while the day is still running.
        $absent = $workdays->filter(fn ($d) => ! $d->isToday() && ! in_array($d->toDateString(), $present) && ! $leaves->contains(fn (LeaveRequest $l) => $l->covers($d)))->count();
        $present_n = $att->count();

        $counted = $workdays->filter(fn ($d) => ! $d->isToday() || in_array($d->toDateString(), $present))->count();

        return [
            'workdays' => $workdays->count(),
            'present' => $present_n,
            'late' => $att->where('late', true)->count(),
            'leave' => $leaveDays,
            'absent' => $absent,
            'rate' => $counted ? min(100, (int) round(($present_n + $leaveDays) / $counted * 100)) : 100,
        ];
    }
}
