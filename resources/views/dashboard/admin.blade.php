<x-layouts.app title="Dashboard">
    <x-page-header eyebrow="People team" title="Kehadiran hari ini" :subtitle="now()->translatedFormat('l, j F Y').' · '.$employees.' karyawan'">
        <x-slot:actions><a href="{{ route('admin.attendance.recap') }}" class="btn btn-primary"><x-icon name="chart" /> Rekap bulanan</a></x-slot:actions>
    </x-page-header>
    <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="panel bg-brand p-5 text-white"><p class="eyebrow text-white/70">Hadir</p><p class="mt-2 font-display text-[34px] font-semibold leading-none">{{ $stats['present'] }}<span class="text-base font-normal text-white/60"> / {{ $stats['employees'] }}</span></p><p class="mt-2 text-xs text-white/60">{{ $stats['employees'] ? round($stats['present'] / $stats['employees'] * 100) : 0 }}% tim</p></div>
        <x-stat class="panel p-5" label="Terlambat" :value="$stats['late']" hint="masuk setelah {{ \App\Models\Attendance::START }}" />
        <x-stat class="panel p-5" label="Cuti / izin" :value="$stats['leave']" hint="disetujui hari ini" />
        <x-stat class="panel p-5" label="Belum absen" :value="$stats['missing']" hint="tanpa keterangan" />
    </div>

    <div class="grid gap-6 lg:grid-cols-[1.5fr_1fr]">
        <section class="panel p-5">
            <div class="flex flex-wrap items-baseline justify-between gap-2"><p class="font-semibold">Kehadiran 10 hari kerja</p><p class="flex gap-4 text-xs text-muted"><span class="inline-flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-brand"></span>Tepat waktu</span><span class="inline-flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-accent"></span>Terlambat</span></p></div>
            @php $max = max(1, $employees); @endphp
            <div class="mt-6 flex h-60 items-end gap-3" role="img" aria-label="Jumlah karyawan hadir per hari kerja">
                @foreach ($trend as $d)
                    <div class="flex h-full flex-1 flex-col justify-end" title="{{ $d['date']->translatedFormat('D j M') }}: {{ $d['n'] }} hadir, {{ $d['late'] }} terlambat">
                        <p class="mb-1 text-center text-[11px] font-semibold tabular-nums">{{ $d['n'] }}</p>
                        <div class="rounded-t-md bg-accent" style="height: {{ round($d['late'] / $max * 100) }}%"></div>
                        <div class="rounded-b-md bg-brand" style="height: {{ round(($d['n'] - $d['late']) / $max * 100) }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex gap-3 text-center text-[11px] text-muted">@foreach ($trend as $d)<p class="flex-1">{{ $d['date']->translatedFormat('D') }}<br>{{ $d['date']->day }}</p>@endforeach</div>
        </section>
        <section class="panel">
            <div class="flex items-center justify-between border-b border-line px-5 py-4"><p class="font-semibold">Menunggu persetujuan</p><a href="{{ route('admin.leaves.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-brand underline">Semua</a></div>
            @forelse ($pending as $l)
                <div class="border-b border-line px-5 py-3 last:border-0">
                    <div class="flex items-start justify-between gap-2"><div><p class="text-sm font-semibold">{{ $l->user->name }}</p><p class="text-xs text-muted">{{ \App\Models\LeaveRequest::TYPES[$l->type] }} · {{ $l->rangeLabel() }} · {{ $l->days }} hari</p></div>
                    <form method="POST" action="{{ route('admin.leaves.review', $l) }}" class="flex gap-1">@csrf @method('PATCH')<input type="hidden" name="decision" value="approved"><button class="btn btn-primary btn-sm">Setujui</button></form></div>
                </div>
            @empty
                <x-empty title="Tidak ada pengajuan baru" icon="check" />
            @endforelse
        </section>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <section class="panel">
            <p class="border-b border-line px-5 py-4 font-semibold">Cuti hari ini</p>
            @forelse ($onLeave as $l)<div class="flex justify-between border-b border-line px-5 py-3 text-sm last:border-0"><span class="font-medium">{{ $l->user->name }}</span><span class="text-muted">{{ \App\Models\LeaveRequest::TYPES[$l->type] }}</span></div>
            @empty<x-empty title="Semua masuk" icon="users" />@endforelse
        </section>
        <section class="panel">
            <p class="border-b border-line px-5 py-4 font-semibold">Cuti 2 minggu ke depan</p>
            @forelse ($upcoming as $l)<div class="flex justify-between border-b border-line px-5 py-3 text-sm last:border-0"><span class="font-medium">{{ $l->user->name }}</span><span class="text-muted">{{ $l->rangeLabel() }}</span></div>
            @empty<x-empty title="Belum ada jadwal cuti" icon="calendar" />@endforelse
        </section>
        <section class="panel p-5">
            <p class="font-semibold">Hadir per departemen</p>
            <div class="mt-4 space-y-3">@foreach ($byDept as $d)
                <div><div class="flex justify-between text-sm"><span>{{ $d->department ?? '—' }}</span><span class="tabular-nums text-muted">{{ $d->in }}/{{ $d->n }}</span></div><div class="mt-1 h-2 overflow-hidden rounded-full bg-line"><div class="h-full rounded-full bg-brand" style="width: {{ round($d->in / max(1, $d->n) * 100) }}%"></div></div></div>
            @endforeach</div>
        </section>
    </div>
</x-layouts.app>
