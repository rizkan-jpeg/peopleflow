<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $leaves = $user->leaveRequests()->with('reviewer')->latest()->get();

        return view('leaves.index', compact('user', 'leaves'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(LeaveRequest::TYPES))],
            'start_date' => ['required', 'date', 'after_or_equal:'.today()->subDays(3)->toDateString(), 'before_or_equal:'.today()->addMonths(6)->toDateString()],
            'end_date' => ['required', 'date', 'after_or_equal:start_date', 'before_or_equal:'.today()->addMonths(6)->toDateString()],
            'reason' => ['required', 'string', 'min:5', 'max:200'],
        ], ['start_date.after_or_equal' => 'Tanggal mulai paling lambat 3 hari ke belakang.', 'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.']);

        $start = Carbon::parse($data['start_date']);
        $end = Carbon::parse($data['end_date']);
        if ($data['type'] !== 'sick' && $start->lt(today())) {
            return back()->withInput()->withErrors(['start_date' => 'Hanya izin sakit yang boleh diajukan mundur.']);
        }
        $days = LeaveRequest::workdays($start, $end);
        if ($days === 0) {
            return back()->withInput()->withErrors(['end_date' => 'Rentang ini hanya berisi akhir pekan.']);
        }
        if ($days > 14) {
            return back()->withInput()->withErrors(['end_date' => 'Maksimal 14 hari kerja per pengajuan.']);
        }
        if ($user->leaveRequests()->whereIn('status', LeaveRequest::ACTIVE)->whereDate('start_date', '<=', $end)->whereDate('end_date', '>=', $start)->exists()) {
            return back()->withInput()->withErrors(['start_date' => 'Bertabrakan dengan pengajuan lain yang masih aktif.']);
        }
        if ($data['type'] === 'annual' && $days > $user->annualLeaveLeft($start->year)) {
            return back()->withInput()->withErrors(['end_date' => "Sisa cuti tahunan {$user->annualLeaveLeft($start->year)} hari, pengajuan ini {$days} hari kerja."]);
        }
        $user->leaveRequests()->create($data + ['days' => $days]);

        return back()->with('ok', "Pengajuan {$days} hari kerja terkirim. Menunggu persetujuan HR.");
    }

    public function cancel(Request $request, LeaveRequest $leave)
    {
        abort_unless($leave->user_id === $request->user()->id, 404);
        $ok = $leave->status === 'pending' || ($leave->status === 'approved' && $leave->start_date->isFuture());
        if (! $ok) {
            return back()->with('error', 'Pengajuan ini tidak bisa dibatalkan lagi.');
        }
        $leave->update(['status' => 'cancelled']);

        return back()->with('ok', 'Pengajuan dibatalkan.');
    }
}
