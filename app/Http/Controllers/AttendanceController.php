<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Support\Recap;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $today = $user->attendances()->whereDate('date', today())->first();
        $leaveToday = $user->leaveRequests()->where('status', 'approved')->whereDate('start_date', '<=', today())->whereDate('end_date', '>=', today())->first();
        $recent = $user->attendances()->latest('date')->take(7)->get();
        $recap = Recap::forUser($user, now()->startOfMonth());
        $leaves = $user->leaveRequests()->latest()->take(4)->get();

        return view('dashboard.user', compact('user', 'today', 'leaveToday', 'recent', 'recap', 'leaves'));
    }

    public function clockIn(Request $request)
    {
        $data = $request->validate(['mode' => ['required', Rule::in(array_keys(Attendance::MODES))], 'note' => ['nullable', 'string', 'max:120']]);
        $user = $request->user();
        if (today()->isWeekend()) {
            return back()->with('error', 'Hari ini akhir pekan, absensi tidak dibuka.');
        }
        if ($user->leaveRequests()->where('status', 'approved')->whereDate('start_date', '<=', today())->whereDate('end_date', '>=', today())->exists()) {
            return back()->with('error', 'Kamu sedang cuti hari ini.');
        }
        if ($user->attendances()->whereDate('date', today())->exists()) {
            return back()->with('error', 'Kamu sudah absen masuk hari ini.');
        }
        $late = now()->format('H:i') > Attendance::START;
        $user->attendances()->create($data + ['date' => today(), 'check_in' => now()->format('H:i:s'), 'late' => $late]);

        return back()->with('ok', 'Absen masuk '.now()->format('H.i').($late ? ' — tercatat terlambat.' : '. Selamat bekerja!'));
    }

    public function clockOut(Request $request)
    {
        $a = $request->user()->attendances()->whereDate('date', today())->first();
        if (! $a) {
            return back()->with('error', 'Belum ada absen masuk hari ini.');
        }
        if ($a->check_out) {
            return back()->with('error', 'Kamu sudah absen pulang.');
        }
        $a->update(['check_out' => now()->format('H:i:s')]);

        return back()->with('ok', 'Absen pulang '.now()->format('H.i').'. Durasi kerja '.$a->duration().'.');
    }

    public function history(Request $request)
    {
        $month = $this->month($request);
        $user = $request->user();
        $records = $user->attendances()->whereBetween('date', [$month->toDateString(), $month->copy()->endOfMonth()->toDateString()])->get()->keyBy(fn ($a) => $a->date->toDateString());
        $leaves = $user->leaveRequests()->where('status', 'approved')->whereDate('start_date', '<=', $month->copy()->endOfMonth())->whereDate('end_date', '>=', $month)->get();
        $recap = Recap::forUser($user, $month);

        return view('attendance.history', compact('month', 'records', 'leaves', 'recap'));
    }

    private function month(Request $request): Carbon
    {
        $m = $request->query('bulan');

        return $m && preg_match('/^\d{4}-\d{2}$/', $m) ? Carbon::createFromFormat('Y-m-d', $m.'-01')->startOfDay() : now()->startOfMonth();
    }
}
