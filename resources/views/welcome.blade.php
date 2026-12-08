<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PeopleFlow — absensi & pengajuan cuti</title>
    <meta name="description" content="PeopleFlow: absen masuk/pulang sekali ketuk, ajukan cuti dengan sisa kuota otomatis, dan rekap kehadiran bulanan untuk HR. Proyek portofolio dengan data contoh.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="{{ config('kit.fonts') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper text-ink">
<p class="bg-brand px-4 py-1.5 text-center text-[11px] font-medium text-white/80">{{ config('kit.demo_notice') }}</p>
<header class="mx-auto flex max-w-[1200px] items-center justify-between px-6 py-5">
    <a href="/" class="flex items-center gap-2.5"><span class="grid size-9 place-items-center rounded-xl bg-brand font-display text-sm font-bold text-accent">pf</span><span class="font-display text-lg font-semibold">PeopleFlow</span></a>
    <nav class="flex items-center gap-3 text-sm">
        @auth<a href="{{ route(auth()->user()->homeRoute()) }}" class="btn btn-primary btn-sm px-4">Buka aplikasi</a>
        @else<a href="{{ route('login') }}" class="px-2 font-medium text-muted hover:text-ink">Masuk</a><a href="{{ route('register') }}" class="btn btn-primary btn-sm px-4">Daftar karyawan</a>@endauth
    </nav>
</header>

<section class="mx-auto grid max-w-[1200px] items-center gap-12 px-6 pb-16 pt-8 lg:grid-cols-[1fr_1.05fr]">
    <div class="fade-up">
        <span class="inline-flex items-center gap-2 rounded-full bg-mint px-3 py-1 text-xs font-semibold text-brand"><span class="size-1.5 rounded-full bg-ok"></span>HR ringan untuk tim 10–200 orang</span>
        <h1 class="mt-5 font-display text-[44px] font-semibold leading-[1.05] tracking-tight sm:text-[56px]">Absen, cuti, dan rekap kehadiran dalam satu alur.</h1>
        <p class="mt-5 max-w-lg text-lg text-muted">Karyawan absen masuk dan pulang sekali ketuk. Pengajuan cuti langsung menghitung hari kerja dan sisa kuota. HR menyetujui dan mengunduh rekap bulanan dalam CSV.</p>
        <div class="mt-8 flex flex-wrap gap-3"><a href="{{ route('login') }}" class="btn btn-primary px-6 py-3">Coba akun demo</a><a href="#fitur" class="btn btn-ghost px-6 py-3">Lihat fitur</a></div>
    </div>
    <div class="relative fade-up">
        <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1100&h=860&q=78" alt="Tim bekerja di kantor" class="aspect-[11/8.6] w-full rounded-[28px] object-cover">
        <div class="absolute -bottom-8 -left-4 w-64 rounded-2xl bg-surface p-4 shadow-xl sm:-left-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Hari ini</p>
            <div class="mt-2 flex items-end justify-between"><p class="font-display text-3xl font-semibold">08.47</p><span class="rounded-full bg-mint px-2.5 py-1 text-xs font-semibold text-ok">Tepat waktu</span></div>
            <div class="mt-3 h-2 overflow-hidden rounded-full bg-line"><div class="h-full w-[92%] rounded-full bg-brand"></div></div>
            <p class="mt-1.5 text-xs text-muted">Kehadiran bulan ini 92%</p>
        </div>
        <div class="absolute -right-3 top-6 rounded-2xl bg-brand px-4 py-3 text-white shadow-xl"><p class="text-xs text-white/70">Sisa cuti tahunan</p><p class="font-display text-2xl font-semibold">9 <span class="text-sm font-normal text-white/70">/ 12 hari</span></p></div>
    </div>
</section>

<section id="fitur" class="mx-auto mt-10 grid max-w-[1200px] gap-5 px-6 md:grid-cols-3">
    @foreach ([['clock', 'Absen masuk & pulang', 'Jam masuk di atas 09.00 otomatis ditandai terlambat. Satu absen per hari, tertutup di akhir pekan dan saat cuti.'], ['calendar', 'Cuti tanpa hitung manual', 'Hari kerja dihitung otomatis, kuota cuti tahunan dicek, dan tanggal yang bertabrakan ditolak.'], ['chart', 'Rekap untuk HR', 'Kehadiran harian per departemen, rekap bulanan per karyawan, dan unduhan CSV.']] as [$i, $t, $d])
        <div class="rounded-[var(--radius-panel)] border border-line bg-surface p-6"><span class="grid size-11 place-items-center rounded-xl bg-mint text-brand"><x-icon :name="$i" class="size-5" /></span><p class="mt-4 font-display text-lg font-semibold">{{ $t }}</p><p class="mt-1.5 text-sm text-muted">{{ $d }}</p></div>
    @endforeach
</section>

<footer class="mx-auto mt-20 flex max-w-[1200px] flex-wrap justify-between gap-3 border-t border-line px-6 py-8 text-xs text-muted">
    <p><span class="font-semibold text-ink">PeopleFlow</span> · proyek portofolio Laravel oleh Rizkan Aziz</p>
    <p>Foto: Alex Kotliarskyi, Jud Mackrill / Unsplash</p>
</footer>
</body>
</html>
