<?php

return [
    'name' => env('APP_NAME', 'PeopleFlow'),
    'tagline' => 'Absensi & pengajuan cuti',
    'logo' => 'pf',
    'fonts' => 'https://fonts.bunny.net/css?family=sora:500,600,700|figtree:400,500,600,700&display=swap',

    'auth_image' => 'https://images.unsplash.com/photo-1572021335469-31706a17aaef?auto=format&fit=crop&w=1100&h=1400&q=78',
    'auth_quote' => 'Absen sekali ketuk, cuti tanpa formulir kertas.',

    'admin_nav' => [
        ['Dashboard', 'admin.dashboard', 'grid'],
        ['Absensi harian', 'admin.attendance.daily', 'clock'],
        ['Rekap bulanan', 'admin.attendance.recap', 'chart', 'admin.attendance.recap|admin.attendance.csv'],
        ['Pengajuan cuti', 'admin.leaves.index', 'calendar', 'admin.leaves.*'],
        ['Karyawan', 'admin.employees.index', 'users', 'admin.employees.*'],
        ['Akun', 'admin.users.index', 'briefcase', 'admin.users.*'],
    ],

    'user_nav' => [
        ['Hari ini', 'dashboard', 'grid'],
        ['Riwayat absensi', 'attendance.history', 'clock'],
        ['Cuti & izin', 'leaves.index', 'calendar', 'leaves.*'],
    ],

    'demo_notice' => 'Proyek portofolio — perusahaan dan karyawan adalah data contoh fiktif.',
];
