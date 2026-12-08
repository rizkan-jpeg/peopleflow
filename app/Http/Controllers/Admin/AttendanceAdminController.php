<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Support\Recap;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AttendanceAdminController extends Controller
{
    public function daily(Request $request)
    {
        try {
            $date = Carbon::parse($request->query('tanggal', today()->toDateString()))->startOfDay()->min(today());
        } catch (\Throwable) {
            $date = today();
        }
        $dept = $request->query('departemen');
        $employees = User::where('role', 'user')->when($dept, fn ($q) => $q->where('department', $dept))->orderBy('name')->get();
        $att = Attendance::whereDate('date', $date)->get()->keyBy('user_id');
        $leaves = LeaveRequest::where('status', 'approved')->whereDate('start_date', '<=', $date)->whereDate('end_date', '>=', $date)->get()->keyBy('user_id');
        $departments = User::where('role', 'user')->distinct()->orderBy('department')->pluck('department');

        return view('admin.attendance.daily', compact('date', 'employees', 'att', 'leaves', 'departments', 'dept'));
    }

    public function recap(Request $request)
    {
        [$month, $rows] = $this->rows($request);

        return view('admin.attendance.recap', compact('month', 'rows'));
    }

    public function csv(Request $request)
    {
        [$month, $rows] = $this->rows($request);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['NIK', 'Nama', 'Departemen', 'Hari kerja', 'Hadir', 'Terlambat', 'Cuti/izin', 'Tidak hadir', 'Kehadiran %']);
            foreach ($rows as [$u, $r]) {
                fputcsv($out, [$u->employee_no, $u->name, $u->department, $r['workdays'], $r['present'], $r['late'], $r['leave'], $r['absent'], $r['rate']]);
            }
            fclose($out);
        }, 'rekap-absensi-'.$month->format('Y-m').'.csv', ['Content-Type' => 'text/csv']);
    }

    private function rows(Request $request): array
    {
        $m = $request->query('bulan');
        $month = $m && preg_match('/^\d{4}-\d{2}$/', $m) ? Carbon::createFromFormat('Y-m-d', $m.'-01')->startOfDay() : now()->startOfMonth();
        $rows = User::where('role', 'user')->orderBy('department')->orderBy('name')->get()->map(fn ($u) => [$u, Recap::forUser($u, $month)]);

        return [$month, $rows];
    }
}
