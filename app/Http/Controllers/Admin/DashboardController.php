<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $employees = User::where('role', 'user')->count();
        $todayAtt = Attendance::with('user')->whereDate('date', today())->get();
        $onLeave = LeaveRequest::with('user')->where('status', 'approved')->whereDate('start_date', '<=', today())->whereDate('end_date', '>=', today())->get();
        $stats = [
            'present' => $todayAtt->count(),
            'late' => $todayAtt->where('late', true)->count(),
            'leave' => $onLeave->count(),
            'missing' => today()->isWeekend() ? 0 : max(0, $employees - $todayAtt->count() - $onLeave->count()),
            'employees' => $employees,
        ];
        $days = collect(range(13, 0))->map(fn ($i) => today()->subDays($i))->reject->isWeekend()->values();
        $counts = Attendance::whereBetween('date', [$days->first()->toDateString(), today()->toDateString()])->selectRaw('date, count(*) as n, sum(late) as late')->groupBy('date')->get()->keyBy(fn ($r) => substr($r->date, 0, 10));
        $trend = $days->map(fn ($d) => ['date' => $d, 'n' => (int) ($counts[$d->toDateString()]->n ?? 0), 'late' => (int) ($counts[$d->toDateString()]->late ?? 0)]);
        $pending = LeaveRequest::with('user')->where('status', 'pending')->oldest()->take(5)->get();
        $upcoming = LeaveRequest::with('user')->where('status', 'approved')->whereBetween('start_date', [today()->addDay()->toDateString(), today()->addDays(14)->toDateString()])->orderBy('start_date')->take(5)->get();
        $byDept = User::where('role', 'user')->selectRaw('department, count(*) as n')->groupBy('department')->orderByDesc('n')->get()
            ->map(fn ($d) => $d->setAttribute('in', $todayAtt->filter(fn ($a) => $a->user?->department === $d->department)->count()));

        return view('dashboard.admin', compact('stats', 'trend', 'pending', 'onLeave', 'upcoming', 'byDept', 'employees'));
    }
}
