<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class LeaveAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = array_key_exists($request->query('status'), LeaveRequest::STATUSES) ? $request->query('status') : null;
        $leaves = LeaveRequest::with(['user', 'reviewer'])->when($status, fn ($q) => $q->where('status', $status))
            ->orderByRaw("case status when 'pending' then 0 else 1 end")->orderByDesc('start_date')->paginate(20)->withQueryString();
        $counts = LeaveRequest::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('admin.leaves.index', compact('leaves', 'status', 'counts'));
    }

    public function review(Request $request, LeaveRequest $leave)
    {
        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'review_note' => ['nullable', 'string', 'max:200', 'required_if:decision,rejected'],
        ], ['review_note.required_if' => 'Beri alasan penolakan.']);
        if ($leave->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }
        if ($data['decision'] === 'approved' && $leave->type === 'annual'
            && $leave->user->annualLeaveUsed($leave->start_date->year) > $leave->user->leave_quota) {
            return back()->with('error', 'Kuota cuti tahunan '.$leave->user->name.' tidak cukup.');
        }
        $leave->update(['status' => $data['decision'], 'review_note' => $data['review_note'] ?? null, 'reviewer_id' => $request->user()->id, 'reviewed_at' => now()]);

        return back()->with('ok', 'Pengajuan '.$leave->user->name.' '.($data['decision'] === 'approved' ? 'disetujui' : 'ditolak').'.');
    }
}
