# PeopleFlow

**Absensi & pengajuan cuti**: karyawan absen masuk dan pulang sekali ketuk, lalu mengajukan cuti dengan hari kerja dan sisa kuota yang dihitung otomatis. HR menyetujui pengajuan, memantau kehadiran harian, dan mengunduh rekap bulanan.

![Laravel](https://img.shields.io/badge/Laravel_12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2-777BB4?style=flat-square&logo=php&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?style=flat-square&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS_4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=flat-square&logo=sqlite&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat-square&logo=vite&logoColor=white)
![Tests](https://img.shields.io/badge/tests-13_passing-2ea44f?style=flat-square)

> Proyek portofolio. Perusahaan dan karyawan adalah **data contoh fiktif**.

![Landing page](docs/desktop-01-landing.png)
![Dashboard admin](docs/desktop-02-admin-dashboard.png)

## Fitur

| Peran | Fitur |
|---|---|
| **User (karyawan)** | Absen masuk (kantor / WFH / dinas luar) dan pulang. Masuk setelah 09.00 ditandai terlambat. Satu absen per hari; ditutup di akhir pekan dan saat cuti |
| | Kalender absensi bulanan: hadir, terlambat, cuti, tidak hadir |
| | Ajukan cuti tahunan, sakit, izin, atau cuti tanpa gaji. Hanya Senin–Jumat yang dihitung; tanggal bertabrakan dan kuota yang kurang ditolak; hanya izin sakit yang boleh diajukan mundur (maks. 3 hari) |
| | Batalkan pengajuan yang masih menunggu, atau yang sudah disetujui tetapi belum dimulai |
| **Admin (HR)** | Dashboard: hadir / terlambat / cuti / belum absen hari ini, grafik 10 hari kerja, persetujuan cepat, kehadiran per departemen |
| | Absensi harian per tanggal dan departemen |
| | Rekap bulanan per karyawan (hadir, terlambat, cuti, tidak hadir, % kehadiran) dan unduhan CSV |
| | Setujui atau tolak cuti (penolakan wajib beralasan; kuota dicek ulang saat menyetujui) |
| | Data karyawan: NIK, departemen, jabatan, tanggal bergabung, kuota cuti |

Keamanan dasar: password di-hash, CSRF di semua form, rate limit login, role dicek di server, validasi semua input, dan karyawan hanya bisa membatalkan pengajuannya sendiri.

## Instalasi

```bash
git clone https://github.com/rizkan-jpeg/peopleflow.git && cd peopleflow
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
php artisan serve
```

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Admin (HR) | `admin@demo.test` | `password` |
| User (karyawan) | `user@demo.test` | `password` |

## Tes

```bash
php artisan test   # 13 tes PeopleFlow: role, absen tepat waktu/terlambat, akhir pekan & saat cuti, hitung hari kerja, validasi cuti, kuota, persetujuan, rekap & CSV, data karyawan
```

Tes yang bergantung pada jam memakai `Carbon::setTestNow`, jadi hasilnya sama di hari apa pun.

## Struktur

Dibangun di atas starter kit Laravel milik saya sendiri (auth admin/user, middleware role, layout, komponen Blade). File khusus PeopleFlow:
- `app/Models/{Attendance,LeaveRequest}.php`
- `app/Support/Recap.php` (rekap bulanan)
- `app/Casts/DateOnly.php`
- `app/Http/Controllers/{AttendanceController,LeaveController,Admin/*}.php`
- `routes/project.php`
- `resources/views`
- `resources/css/theme.css`

## Kredit

Foto dari [Unsplash](https://unsplash.com) (lisensi Unsplash): Alex Kotliarskyi, Jud Mackrill. Font: Sora & Figtree (Bunny Fonts).

Dikembangkan dengan bantuan AI (Claude): saya menentukan scope, arah desain, dan meninjau serta menguji hasilnya.
