<x-layouts.app title="Pengajuan cuti">
    <x-page-header eyebrow="Cuti & izin" title="Pengajuan karyawan" />
    <div class="mb-4 flex flex-wrap gap-2 text-sm">
        <a href="{{ route('admin.leaves.index') }}" @class(['btn btn-sm', 'btn-primary' => ! $status, 'btn-ghost' => $status])>Semua</a>
        @foreach (\App\Models\LeaveRequest::STATUSES as $k => $v)<a href="{{ route('admin.leaves.index', ['status' => $k]) }}" @class(['btn btn-sm', 'btn-primary' => $status === $k, 'btn-ghost' => $status !== $k])>{{ $v }} <span class="opacity-60">{{ $counts[$k] ?? 0 }}</span></a>@endforeach
    </div>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Karyawan</th><th>Pengajuan</th><th>Alasan</th><th>Keputusan</th></tr></thead>
            <tbody>
            @forelse ($leaves as $l)
                <tr>
                    <td><p class="font-semibold">{{ $l->user->name }}</p><p class="text-xs text-muted">{{ $l->user->department }} · sisa cuti {{ $l->user->annualLeaveLeft($l->start_date->year) }} hari</p></td>
                    <td class="whitespace-nowrap text-sm"><p class="font-medium">{{ \App\Models\LeaveRequest::TYPES[$l->type] }}</p><p class="text-muted">{{ $l->rangeLabel() }} · {{ $l->days }} hari</p></td>
                    <td class="max-w-64 text-sm text-muted">{{ $l->reason }}</td>
                    <td>
                        @if ($l->status === 'pending')
                            <form method="POST" action="{{ route('admin.leaves.review', $l) }}" class="flex min-w-72 flex-wrap gap-2">@csrf @method('PATCH')
                                <input name="review_note" class="input flex-1 py-1.5 text-sm" placeholder="Catatan (wajib jika ditolak)" aria-label="Catatan">
                                <button name="decision" value="approved" class="btn btn-primary btn-sm">Setujui</button>
                                <button name="decision" value="rejected" class="btn btn-danger btn-sm">Tolak</button>
                            </form>
                        @else
                            <x-badge :tone="\App\Models\LeaveRequest::TONES[$l->status]">{{ \App\Models\LeaveRequest::STATUSES[$l->status] }}</x-badge>
                            @if ($l->reviewer)<p class="mt-1 text-xs text-muted">{{ $l->reviewer->name }} · {{ $l->reviewed_at?->translatedFormat('j M') }}{{ $l->review_note ? ' · “'.$l->review_note.'”' : '' }}</p>@endif
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4"><x-empty title="Tidak ada pengajuan" icon="calendar" /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $leaves->links() }}</div>
</x-layouts.app>
