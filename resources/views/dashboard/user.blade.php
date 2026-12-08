<x-layouts.app title="Hari ini">
    <x-page-header :eyebrow="now()->translatedFormat('l, j F Y')" title="Halo, {{ Str::before($user->name, ' ') }}" :subtitle="trim(($user->position ?? '').' · '.($user->department ?? ''), ' ·')" />

    <div class="grid gap-6 lg:grid-cols-[1.15fr_1fr]">
        <section class="panel overflow-hidden">
            <div class="bg-brand p-6 text-white">
                <p class="text-sm text-white/70">Jam kerja dimulai {{ \App\Models\Attendance::START }}</p>
                <p class="mt-1 font-display text-5xl font-semibold tabular-nums" data-clock>{{ now()->format('H.i') }}</p>
            </div>
            <div class="p-6">
                @if ($leaveToday)
                    <div class="rounded-2xl bg-mint p-4"><p class="font-semibold text-brand">Kamu sedang {{ Str::lower(\App\Models\LeaveRequest::TYPES[$leaveToday->type]) }}</p><p class="text-sm text-muted">{{ $leaveToday->rangeLabel() }}. Absensi ditutup.</p></div>
                @elseif (today()->isWeekend())
                    <div class="rounded-2xl bg-paper p-4"><p class="font-semibold">Akhir pekan</p><p class="text-sm text-muted">Absensi dibuka lagi Senin.</p></div>
                @elseif (! $today)
                    <form method="POST" action="{{ route('attendance.in') }}" class="grid gap-4 sm:grid-cols-[1fr_auto] sm:items-end">@csrf
                        <x-field label="Lokasi kerja" name="mode" type="select" :options="\App\Models\Attendance::MODES" value="office" />
                        <button class="btn btn-primary px-8 py-3">Absen masuk</button>
                        <x-field class="sm:col-span-2" label="Catatan (opsional)" name="note" placeholder="mis. meeting klien pagi" />
                    </form>
                @else
                    <div class="grid grid-cols-3 gap-3 text-center">
                        <div class="rounded-2xl bg-paper p-3"><p class="text-xs text-muted">Masuk</p><p class="mt-1 font-display text-2xl font-semibold">{{ $today->hhmm($today->check_in) }}</p></div>
                        <div class="rounded-2xl bg-paper p-3"><p class="text-xs text-muted">Pulang</p><p class="mt-1 font-display text-2xl font-semibold">{{ $today->hhmm($today->check_out) }}</p></div>
                        <div class="rounded-2xl bg-paper p-3"><p class="text-xs text-muted">Durasi</p><p class="mt-1 font-display text-2xl font-semibold">{{ $today->duration() ?? '…' }}</p></div>
                    </div>
                    <p class="mt-3 flex items-center gap-2 text-sm">{{ \App\Models\Attendance::MODES[$today->mode] }} · <x-badge :tone="$today->late ? 'warn' : 'ok'">{{ $today->late ? 'Terlambat' : 'Tepat waktu' }}</x-badge></p>
                    @unless ($today->check_out)
                        <form method="POST" action="{{ route('attendance.out') }}" class="mt-4">@csrf<button class="btn btn-primary w-full py-3" data-confirm="Absen pulang sekarang?">Absen pulang</button></form>
                    @endunless
                @endif
            </div>
        </section>

        <section class="grid gap-4">
            <div class="grid grid-cols-2 gap-4">
                <x-stat class="panel p-5" label="Kehadiran {{ now()->translatedFormat('F') }}" :value="$recap['rate'].'%'" :hint="$recap['present'].' hadir dari '.$recap['workdays'].' hari kerja'" />
                <x-stat class="panel p-5" label="Terlambat" :value="$recap['late']" hint="bulan ini" />
            </div>
            <div class="panel p-5">
                <div class="flex items-baseline justify-between"><p class="eyebrow">Sisa cuti tahunan {{ now()->year }}</p><a href="{{ route('leaves.index') }}" class="text-xs font-semibold text-brand underline">Ajukan cuti</a></div>
                <p class="mt-2 font-display text-[34px] font-semibold leading-none">{{ $user->annualLeaveLeft() }} <span class="text-base font-normal text-muted">/ {{ $user->leave_quota }} hari</span></p>
                <x-progress class="mt-3" :value="(int) round($user->annualLeaveLeft() / max(1, $user->leave_quota) * 100)" />
            </div>
        </section>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1.15fr_1fr]">
        <section class="panel overflow-x-auto">
            <div class="flex items-center justify-between border-b border-line px-5 py-4"><p class="font-semibold">7 absensi terakhir</p><a href="{{ route('attendance.history') }}" class="text-xs font-semibold text-brand underline">Kalender</a></div>
            <table class="table"><tbody>
                @forelse ($recent as $a)
                    <tr><td class="text-sm font-medium">{{ $a->date->translatedFormat('D, j M') }}</td><td class="text-sm tabular-nums">{{ $a->hhmm($a->check_in) }} – {{ $a->hhmm($a->check_out) }}</td><td class="text-sm text-muted">{{ \App\Models\Attendance::MODES[$a->mode] }}</td><td class="text-right">@if ($a->late)<x-badge tone="warn">Terlambat</x-badge>@endif</td></tr>
                @empty
                    <tr><td><x-empty title="Belum ada absensi" icon="clock" /></td></tr>
                @endforelse
            </tbody></table>
        </section>
        <section class="panel">
            <p class="border-b border-line px-5 py-4 font-semibold">Pengajuan terakhir</p>
            @forelse ($leaves as $l)
                <div class="flex items-center justify-between gap-3 border-b border-line px-5 py-3 last:border-0"><div><p class="text-sm font-semibold">{{ \App\Models\LeaveRequest::TYPES[$l->type] }} · {{ $l->days }} hari</p><p class="text-xs text-muted">{{ $l->rangeLabel() }}</p></div><x-badge :tone="\App\Models\LeaveRequest::TONES[$l->status]">{{ \App\Models\LeaveRequest::STATUSES[$l->status] }}</x-badge></div>
            @empty
                <x-empty title="Belum ada pengajuan" icon="calendar" />
            @endforelse
        </section>
    </div>
</x-layouts.app>
