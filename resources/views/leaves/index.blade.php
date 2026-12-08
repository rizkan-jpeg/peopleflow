<x-layouts.app title="Cuti & izin">
    <x-page-header eyebrow="Cuti & izin" title="Pengajuan saya" :subtitle="'Sisa cuti tahunan: '.$user->annualLeaveLeft().' dari '.$user->leave_quota.' hari'" />
    <div class="grid gap-6 lg:grid-cols-[1fr_1.5fr]">
        <form method="POST" action="{{ route('leaves.store') }}" class="panel grid gap-4 self-start p-6">@csrf
            <p class="font-semibold">Ajukan baru</p>
            <x-field label="Jenis" name="type" type="select" :options="\App\Models\LeaveRequest::TYPES" value="annual" />
            <div class="grid grid-cols-2 gap-3">
                <x-field label="Mulai" name="start_date" type="date" :value="today()->addDays(7)->toDateString()" />
                <x-field label="Selesai" name="end_date" type="date" :value="today()->addDays(7)->toDateString()" />
            </div>
            <x-field label="Alasan" name="reason" type="textarea" rows="3" />
            <p class="text-xs text-muted">Hanya hari Senin–Jumat yang dihitung. Izin sakit boleh diajukan sampai 3 hari ke belakang.</p>
            <button class="btn btn-primary">Kirim pengajuan</button>
        </form>
        <section class="panel overflow-x-auto">
            @if ($leaves->isEmpty())
                <x-empty title="Belum ada pengajuan" icon="calendar" />
            @else
            <table class="table">
                <thead><tr><th>Jenis</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
                <tbody>@foreach ($leaves as $l)
                    <tr>
                        <td><p class="font-semibold">{{ \App\Models\LeaveRequest::TYPES[$l->type] }}</p><p class="max-w-56 truncate text-xs text-muted">{{ $l->reason }}</p></td>
                        <td class="whitespace-nowrap text-sm">{{ $l->rangeLabel() }}<br><span class="text-muted">{{ $l->days }} hari kerja</span></td>
                        <td><x-badge :tone="\App\Models\LeaveRequest::TONES[$l->status]">{{ \App\Models\LeaveRequest::STATUSES[$l->status] }}</x-badge>@if ($l->review_note)<p class="mt-1 max-w-48 text-xs text-muted">“{{ $l->review_note }}”</p>@endif</td>
                        <td class="text-right">@if ($l->status === 'pending' || ($l->status === 'approved' && $l->start_date->isFuture()))<form method="POST" action="{{ route('leaves.cancel', $l) }}">@csrf<button class="btn btn-ghost btn-sm" data-confirm="Batalkan pengajuan ini?">Batalkan</button></form>@endif</td>
                    </tr>
                @endforeach</tbody>
            </table>
            @endif
        </section>
    </div>
</x-layouts.app>
