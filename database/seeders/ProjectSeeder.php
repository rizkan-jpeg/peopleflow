<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;

/** Fictional 18-person company: ~6 weeks of attendance and a mix of leave requests. */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(25);
        $admin = User::firstWhere('email', 'admin@demo.test');
        $admin->update(['name' => 'Rani Kusuma (HR)']);
        $demo = User::firstWhere('email', 'user@demo.test');
        $demo->update(['name' => 'Bagas Pratama', 'employee_no' => 'PF-1001', 'department' => 'Engineering', 'position' => 'Backend Developer', 'joined_at' => '2024-03-04']);

        $people = [
            ['Anisa Rahma', 'Engineering', 'Frontend Developer'], ['Yusuf Hakim', 'Engineering', 'Engineering Lead'], ['Lina Hartati', 'Engineering', 'QA Engineer'],
            ['Doni Saputra', 'Produk', 'Product Manager'], ['Maya Kartika', 'Produk', 'UI/UX Designer'], ['Rizky Ananda', 'Produk', 'Product Designer'],
            ['Fitri Handayani', 'Marketing', 'Marketing Lead'], ['Arif Wibowo', 'Marketing', 'Content Specialist'], ['Nadia Safitri', 'Marketing', 'Social Media Specialist'],
            ['Hendra Gunawan', 'Keuangan', 'Finance Manager'], ['Sari Wulandari', 'Keuangan', 'Accounting Staff'],
            ['Agus Setiawan', 'Operasional', 'Operations Lead'], ['Tika Maharani', 'Operasional', 'Customer Support'], ['Eko Prasetyo', 'Operasional', 'Customer Support'],
            ['Wulan Sari', 'People', 'HR Generalist'], ['Gilang Ramadhan', 'Engineering', 'DevOps Engineer'], ['Putu Ayu', 'Produk', 'Data Analyst'],
        ];
        $staff = collect($people)->map(fn ($p, $i) => User::create([
            'name' => $p[0], 'email' => strtolower(str_replace(' ', '.', $p[0])).'@contoh.test', 'password' => 'password', 'role' => 'user',
            'employee_no' => 'PF-'.(1002 + $i), 'department' => $p[1], 'position' => $p[2], 'joined_at' => Carbon::parse('2021-01-11')->addDays(mt_rand(0, 1300)),
        ]))->prepend($demo);

        $wd = function (int $offset) {
            $d = today()->addDays($offset);
            while ($d->isWeekend()) {
                $d->addDay();
            }

            return $d;
        };
        $leave = function (User $u, string $type, Carbon $start, int $len, string $status, string $reason, ?string $note = null) use ($admin) {
            $end = $start->copy();
            for ($n = 1; $n < $len; $n++) {
                do { $end->addDay(); } while ($end->isWeekend());
            }

            return LeaveRequest::create(['user_id' => $u->id, 'type' => $type, 'start_date' => $start, 'end_date' => $end, 'days' => LeaveRequest::workdays($start, $end), 'reason' => $reason, 'status' => $status,
                'reviewer_id' => $status === 'pending' ? null : $admin->id, 'reviewed_at' => $status === 'pending' ? null : $start->copy()->subDays(3)->min(now()), 'review_note' => $note, 'created_at' => $start->copy()->subDays(7)->min(now()->subHour())]);
        };
        $s = fn ($name) => $staff->firstWhere('name', $name);
        $leave($demo, 'annual', $wd(-20), 2, 'approved', 'Acara keluarga di Solo.');
        $leave($demo, 'annual', $wd(12), 1, 'approved', 'Mengurus perpanjangan SIM.');
        $leave($demo, 'annual', $wd(16), 3, 'pending', 'Liburan akhir tahun bersama keluarga.');
        $leave($s('Maya Kartika'), 'annual', $wd(0), 3, 'approved', 'Pernikahan saudara di Bali.');
        $leave($s('Eko Prasetyo'), 'sick', today()->subWeekday(), 2, 'approved', 'Demam, ada surat dokter.');
        $leave($s('Fitri Handayani'), 'annual', $wd(4), 2, 'approved', 'Menghadiri wisuda adik.');
        $leave($s('Yusuf Hakim'), 'annual', $wd(9), 5, 'pending', 'Cuti akhir tahun.');
        $leave($s('Sari Wulandari'), 'permit', $wd(2), 1, 'pending', 'Mengurus dokumen di kelurahan.');
        $leave($s('Arif Wibowo'), 'annual', $wd(6), 2, 'pending', 'Pulang kampung.');
        $leave($s('Tika Maharani'), 'annual', $wd(3), 4, 'rejected', 'Liburan.', 'Bersamaan dengan jadwal rilis; ajukan minggu depan.');
        $leave($s('Doni Saputra'), 'annual', $wd(-12), 3, 'approved', 'Liburan ke Lombok.');
        $leave($s('Lina Hartati'), 'sick', $wd(-8), 1, 'approved', 'Sakit gigi.');
        $leave($s('Hendra Gunawan'), 'unpaid', $wd(-25), 2, 'approved', 'Urusan pribadi.');

        $leaves = LeaveRequest::where('status', 'approved')->get();
        $rows = [];
        foreach (CarbonPeriod::create(today()->subDays(40), today()) as $day) {
            if ($day->isWeekend()) {
                continue;
            }
            foreach ($staff as $u) {
                if ($leaves->contains(fn ($l) => $l->user_id === $u->id && $l->covers($day))) {
                    continue;
                }
                if ($day->isToday() && ($u->is($demo) || mt_rand(1, 100) <= 18)) {
                    continue; // not clocked in yet
                }
                if (! $day->isToday() && mt_rand(1, 100) <= 3) {
                    continue; // absent without notice
                }
                $late = mt_rand(1, 100) <= ($u->department === 'Operasional' ? 18 : 10);
                $in = $late ? sprintf('09:%02d:%02d', mt_rand(3, 45), mt_rand(0, 59)) : sprintf('%02d:%02d:%02d', mt_rand(0, 1) ? 8 : 7, mt_rand(0, 1) ? mt_rand(30, 59) : mt_rand(0, 59), mt_rand(0, 59));
                if ($in < '07:30') {
                    $in = '07:4'.mt_rand(0, 9).':12';
                }
                $rows[] = ['user_id' => $u->id, 'date' => $day->toDateString(), 'check_in' => $in,
                    'check_out' => $day->isToday() ? null : sprintf('%02d:%02d:%02d', mt_rand(17, 18), mt_rand(0, 59), mt_rand(0, 59)),
                    'mode' => ['office', 'office', 'office', 'wfh', 'office', 'field'][mt_rand(0, 5)], 'late' => $late, 'note' => null, 'created_at' => now(), 'updated_at' => now()];
            }
        }
        foreach (array_chunk($rows, 200) as $chunk) {
            Attendance::insert($chunk);
        }
    }
}
