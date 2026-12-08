<x-layouts.app title="Absensi harian">
    <x-page-header eyebrow="Absensi" :title="$date->translatedFormat('l, j F Y')" :subtitle="$att->count().' hadir · '.$leaves->count().' cuti'" />
    <form class="mb-4 flex flex-wrap gap-3" data-autosubmit>
        <input type="date" name="tanggal" value="{{ $date->toDateString() }}" max="{{ today()->toDateString() }}" class="input w-auto" aria-label="Tanggal">
        <select name="departemen" class="input w-auto" aria-label="Departemen"><option value="">Semua departemen</option>@foreach ($departments as $d)<option @selected($dept === $d)>{{ $d }}</option>@endforeach</select>
    </form>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Karyawan</th><th>Departemen</th><th>Masuk</th><th>Pulang</th><th>Lokasi</th><th>Status</th></tr></thead>
            <tbody>@foreach ($employees as $e)
                @php $a = $att[$e->id] ?? null; $l = $leaves[$e->id] ?? null; @endphp
                <tr>
                    <td><p class="font-semibold">{{ $e->name }}</p><p class="text-xs text-muted">{{ $e->employee_no }}</p></td>
                    <td class="text-sm">{{ $e->department }}</td>
                    <td class="tabular-nums">{{ $a?->hhmm($a->check_in) ?? '—' }}</td>
                    <td class="tabular-nums">{{ $a?->hhmm($a->check_out) ?? '—' }}</td>
                    <td class="text-sm text-muted">{{ $a ? \App\Models\Attendance::MODES[$a->mode] : '' }}</td>
                    <td>
                        @if ($a)<x-badge :tone="$a->late ? 'warn' : 'ok'">{{ $a->late ? 'Terlambat' : 'Hadir' }}</x-badge>
                        @elseif ($l)<x-badge tone="brand">{{ \App\Models\LeaveRequest::TYPES[$l->type] }}</x-badge>
                        @elseif ($date->isWeekend())<x-badge>Libur</x-badge>
                        @elseif ($date->isToday())<x-badge>Belum absen</x-badge>
                        @else<x-badge tone="danger">Tidak hadir</x-badge>@endif
                    </td>
                </tr>
            @endforeach</tbody>
        </table>
    </div>
</x-layouts.app>
