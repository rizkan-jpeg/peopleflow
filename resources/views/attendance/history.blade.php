<x-layouts.app title="Riwayat absensi">
    <x-page-header eyebrow="Absensi" :title="$month->translatedFormat('F Y')">
        <x-slot:actions>
            <a href="{{ route('attendance.history', ['bulan' => $month->copy()->subMonth()->format('Y-m')]) }}" class="btn btn-ghost">← Sebelumnya</a>
            @if ($month->lt(now()->startOfMonth()))<a href="{{ route('attendance.history', ['bulan' => $month->copy()->addMonth()->format('Y-m')]) }}" class="btn btn-ghost">Berikutnya →</a>@endif
        </x-slot:actions>
    </x-page-header>
    <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-5">
        @foreach (['Hari kerja' => $recap['workdays'], 'Hadir' => $recap['present'], 'Terlambat' => $recap['late'], 'Cuti / izin' => $recap['leave'], 'Tidak hadir' => $recap['absent']] as $k => $v)<x-stat class="panel p-4" :label="$k" :value="$v" />@endforeach
    </div>
    <div class="panel p-4">
        <div class="grid grid-cols-7 gap-2 text-center text-xs font-semibold uppercase tracking-wider text-muted">@foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $d)<p class="py-2">{{ $d }}</p>@endforeach</div>
        <div class="grid grid-cols-7 gap-2">
            @for ($i = 1; $i < $month->dayOfWeekIso; $i++)<div></div>@endfor
            @for ($d = $month->copy(); $d->lte($month->copy()->endOfMonth()); $d->addDay())
                @php $a = $records[$d->toDateString()] ?? null; $leave = $leaves->first(fn ($l) => $l->covers($d)); $past = $d->lt(today()); @endphp
                <div @class(['min-h-20 rounded-xl border p-2 text-left text-xs',
                    'border-transparent bg-paper/60 text-muted' => $d->isWeekend(),
                    'border-ok/30 bg-mint' => $a && ! $a->late,
                    'border-warn/40 bg-warn/10' => $a && $a->late,
                    'border-brand/20 bg-brand/5' => ! $a && $leave && ! $d->isWeekend(),
                    'border-danger/30 bg-danger/5' => ! $a && ! $leave && $past && ! $d->isWeekend(),
                    'border-line bg-surface' => ! $a && ! $leave && ! $past && ! $d->isWeekend(),
                    'ring-2 ring-brand' => $d->isToday()])>
                    <p class="font-display text-sm font-semibold text-ink">{{ $d->day }}</p>
                    @if ($a)<p class="mt-1 tabular-nums">{{ $a->hhmm($a->check_in) }}–{{ $a->hhmm($a->check_out) }}</p>@if ($a->late)<p class="font-semibold text-warn">Terlambat</p>@endif
                    @elseif ($leave && ! $d->isWeekend())<p class="mt-1 font-semibold text-brand">{{ \App\Models\LeaveRequest::TYPES[$leave->type] }}</p>
                    @elseif ($past && ! $d->isWeekend())<p class="mt-1 font-semibold text-danger">Tidak hadir</p>@endif
                </div>
            @endfor
        </div>
    </div>
</x-layouts.app>
