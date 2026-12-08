<x-layouts.app title="Rekap bulanan">
    <x-page-header eyebrow="Rekap" :title="'Kehadiran '.$month->translatedFormat('F Y')" subtitle="Hari kerja dihitung sampai hari ini.">
        <x-slot:actions>
            <a href="{{ route('admin.attendance.recap', ['bulan' => $month->copy()->subMonth()->format('Y-m')]) }}" class="btn btn-ghost">←</a>
            @if ($month->lt(now()->startOfMonth()))<a href="{{ route('admin.attendance.recap', ['bulan' => $month->copy()->addMonth()->format('Y-m')]) }}" class="btn btn-ghost">→</a>@endif
            <a href="{{ route('admin.attendance.csv', ['bulan' => $month->format('Y-m')]) }}" class="btn btn-primary">Unduh CSV</a>
        </x-slot:actions>
    </x-page-header>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Karyawan</th><th class="text-right">Hadir</th><th class="text-right">Terlambat</th><th class="text-right">Cuti/izin</th><th class="text-right">Tidak hadir</th><th class="w-48">Kehadiran</th></tr></thead>
            <tbody>@foreach ($rows as [$u, $r])
                <tr>
                    <td><p class="font-semibold">{{ $u->name }}</p><p class="text-xs text-muted">{{ $u->department }} · {{ $u->employee_no }}</p></td>
                    <td class="text-right tabular-nums">{{ $r['present'] }}</td>
                    <td @class(['text-right tabular-nums', 'font-semibold text-warn' => $r['late'] >= 3])>{{ $r['late'] }}</td>
                    <td class="text-right tabular-nums">{{ $r['leave'] }}</td>
                    <td @class(['text-right tabular-nums', 'font-semibold text-danger' => $r['absent'] > 0])>{{ $r['absent'] }}</td>
                    <td><x-progress :value="$r['rate']" /></td>
                </tr>
            @endforeach</tbody>
        </table>
    </div>
</x-layouts.app>
