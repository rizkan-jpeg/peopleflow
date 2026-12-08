<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PeopleFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function employee(array $attrs = []): User
    {
        return User::factory()->create(['role' => 'user', 'department' => 'Engineering'] + $attrs)->refresh();
    }

    private function admin(): User
    {
        return User::firstWhere('email', 'admin@demo.test');
    }

    /** Next Monday at the given time, so tests never land on a weekend. */
    private function monday(string $time): Carbon
    {
        $t = today()->next('Monday')->setTimeFromTimeString($time);
        Carbon::setTestNow($t);

        return $t;
    }

    public function test_landing_and_roles(): void
    {
        $this->get('/')->assertOk()->assertSee('PeopleFlow');
        $this->get('/cuti')->assertRedirect('/login');
        $this->actingAs($this->employee())->get('/admin')->assertForbidden();
        $this->actingAs($this->admin())->get('/dashboard')->assertForbidden();
    }

    public function test_clock_in_on_time_then_out(): void
    {
        $this->monday('08:41');
        $u = $this->employee();
        $this->actingAs($u)->post('/absen/masuk', ['mode' => 'office'])->assertSessionHas('ok');
        $a = $u->attendances()->first();
        $this->assertFalse($a->late);
        $this->assertSame('08:41', $a->hhmm($a->check_in));
        $this->assertSame(today()->toDateString(), $a->fresh()->getRawOriginal('date')); // stored date-only

        Carbon::setTestNow(now()->setTime(17, 56));
        $this->actingAs($u)->post('/absen/pulang')->assertSessionHas('ok');
        $this->assertSame('9j 15m', $a->fresh()->duration());
        $this->actingAs($u)->post('/absen/pulang')->assertSessionHas('error');
    }

    public function test_late_clock_in_and_single_check_in_per_day(): void
    {
        $this->monday('09:12');
        $u = $this->employee();
        $this->actingAs($u)->post('/absen/masuk', ['mode' => 'wfh']);
        $this->assertTrue($u->attendances()->first()->late);
        $this->actingAs($u)->post('/absen/masuk', ['mode' => 'office'])->assertSessionHas('error');
        $this->assertSame(1, $u->attendances()->count());
    }

    public function test_no_clock_in_on_weekend_or_during_leave(): void
    {
        $u = $this->employee();
        Carbon::setTestNow(today()->next('Saturday')->setTime(9, 0));
        $this->actingAs($u)->post('/absen/masuk', ['mode' => 'office'])->assertSessionHas('error');

        $mon = $this->monday('08:30');
        LeaveRequest::create(['user_id' => $u->id, 'type' => 'annual', 'start_date' => $mon, 'end_date' => $mon, 'days' => 1, 'reason' => 'Cuti', 'status' => 'approved']);
        $this->actingAs($u)->post('/absen/masuk', ['mode' => 'office'])->assertSessionHas('error');
        $this->assertSame(0, $u->attendances()->count());
        $this->actingAs($u)->post('/absen/masuk', ['mode' => 'moon'])->assertSessionHasErrors('mode');
    }

    public function test_leave_request_counts_workdays_only(): void
    {
        $mon = $this->monday('10:00');
        $u = $this->employee();
        // Thursday to next Tuesday = 4 workdays.
        $this->actingAs($u)->post('/cuti', ['type' => 'annual', 'start_date' => $mon->copy()->addDays(3)->toDateString(), 'end_date' => $mon->copy()->addDays(8)->toDateString(), 'reason' => 'Liburan keluarga'])->assertSessionHas('ok');
        $this->assertSame(4, $u->leaveRequests()->first()->days);
        $this->assertSame(8, $u->annualLeaveLeft());
    }

    public function test_leave_validation_rules(): void
    {
        $mon = $this->monday('10:00');
        $u = $this->employee(['leave_quota' => 3]);
        $post = fn ($type, $s, $e) => $this->actingAs($u)->post('/cuti', ['type' => $type, 'start_date' => $mon->copy()->addDays($s)->toDateString(), 'end_date' => $mon->copy()->addDays($e)->toDateString(), 'reason' => 'Keperluan pribadi']);
        $post('annual', 5, 6)->assertSessionHasErrors('end_date'); // Sat–Sun only
        $post('annual', 2, 1)->assertSessionHasErrors('end_date'); // end before start
        $post('annual', 7, 11)->assertSessionHasErrors('end_date'); // 5 days > quota 3
        $post('permit', -1, -1)->assertSessionHasErrors('start_date'); // only sick may be back-dated
        $post('sick', -3, -3)->assertSessionHas('ok'); // previous Friday
        $post('annual', 1, 2)->assertSessionHas('ok');
        $post('permit', 2, 2)->assertSessionHasErrors('start_date'); // overlaps
        $this->assertSame(2, $u->leaveRequests()->count());
    }

    public function test_employee_cancels_only_own_request(): void
    {
        $this->monday('10:00');
        $u = $this->employee();
        $other = LeaveRequest::where('status', 'pending')->first();
        $this->actingAs($u)->post(route('leaves.cancel', $other))->assertNotFound();
        $this->actingAs($u)->post('/cuti', ['type' => 'annual', 'start_date' => today()->addDays(2)->toDateString(), 'end_date' => today()->addDays(2)->toDateString(), 'reason' => 'Urusan bank']);
        $mine = $u->leaveRequests()->first();
        $this->actingAs($u)->post(route('leaves.cancel', $mine))->assertSessionHas('ok');
        $this->assertSame('cancelled', $mine->fresh()->status);
        $this->assertSame(12, $u->annualLeaveLeft());
    }

    public function test_admin_approves_and_rejects(): void
    {
        $admin = $this->admin();
        [$a, $b] = LeaveRequest::where('status', 'pending')->take(2)->get();
        $this->actingAs($admin)->patch(route('admin.leaves.review', $a), ['decision' => 'approved'])->assertSessionHas('ok');
        $this->assertSame('approved', $a->fresh()->status);
        $this->assertSame($admin->id, $a->fresh()->reviewer_id);
        $this->actingAs($admin)->patch(route('admin.leaves.review', $a), ['decision' => 'rejected', 'review_note' => 'x'])->assertSessionHas('error');
        $this->actingAs($admin)->patch(route('admin.leaves.review', $b), ['decision' => 'rejected'])->assertSessionHasErrors('review_note');
        $this->actingAs($admin)->patch(route('admin.leaves.review', $b), ['decision' => 'rejected', 'review_note' => 'Tim sedang rilis.']);
        $this->assertSame('rejected', $b->fresh()->status);
    }

    public function test_approval_blocked_when_quota_is_exceeded(): void
    {
        $u = $this->employee(['leave_quota' => 2]);
        $start = today()->next('Monday');
        $l = LeaveRequest::create(['user_id' => $u->id, 'type' => 'annual', 'start_date' => $start, 'end_date' => $start->copy()->addDays(2), 'days' => 3, 'reason' => 'Liburan', 'status' => 'pending']);
        $this->actingAs($this->admin())->patch(route('admin.leaves.review', $l), ['decision' => 'approved'])->assertSessionHas('error');
        $this->assertSame('pending', $l->fresh()->status);
    }

    public function test_monthly_recap_and_csv(): void
    {
        $this->actingAs($this->admin())->get('/admin/rekap')->assertOk()->assertSee('Bagas Pratama');
        $csv = $this->actingAs($this->admin())->get('/admin/rekap/csv');
        $csv->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('NIK,Nama,Departemen', $csv->streamedContent());
        $this->assertStringContainsString('PF-1001', $csv->streamedContent());
    }

    public function test_recap_counts_present_late_leave_and_absent(): void
    {
        $mon = $this->monday('08:00');
        Carbon::setTestNow($mon->copy()->addDays(4)->setTime(20, 0)); // Friday evening
        $u = $this->employee();
        Attendance::create(['user_id' => $u->id, 'date' => $mon, 'check_in' => '08:50', 'check_out' => '17:00', 'mode' => 'office', 'late' => false]);
        Attendance::create(['user_id' => $u->id, 'date' => $mon->copy()->addDay(), 'check_in' => '09:20', 'check_out' => '17:00', 'mode' => 'office', 'late' => true]);
        LeaveRequest::create(['user_id' => $u->id, 'type' => 'sick', 'start_date' => $mon->copy()->addDays(2), 'end_date' => $mon->copy()->addDays(2), 'days' => 1, 'reason' => 'Sakit', 'status' => 'approved']);
        $r = \App\Support\Recap::forUser($u, $mon->copy()->startOfMonth());
        $this->assertSame(2, $r['present']);
        $this->assertSame(1, $r['late']);
        $this->assertGreaterThanOrEqual(1, $r['leave']);
        $this->assertGreaterThanOrEqual(2, $r['absent']); // Thu + Fri at least
    }

    public function test_admin_edits_employee(): void
    {
        $u = $this->employee();
        $this->actingAs($this->admin())->put(route('admin.employees.update', $u), ['employee_no' => 'PF-9000', 'department' => 'Produk', 'position' => 'PM', 'joined_at' => '2023-05-02', 'leave_quota' => 14])->assertRedirect();
        $this->assertSame(14, $u->fresh()->leave_quota);
        $this->actingAs($this->admin())->put(route('admin.employees.update', $u), ['employee_no' => 'PF-1001', 'department' => 'Produk', 'position' => 'PM', 'joined_at' => '2023-05-02', 'leave_quota' => 14])->assertSessionHasErrors('employee_no');
        $this->actingAs($this->admin())->get(route('admin.employees.edit', $this->admin()))->assertNotFound();
    }

    public function test_pages_render(): void
    {
        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('Kehadiran hari ini');
        $this->actingAs($this->admin())->get('/admin/absensi')->assertOk();
        $this->actingAs($this->admin())->get('/admin/cuti')->assertOk();
        $this->actingAs($this->admin())->get('/admin/karyawan')->assertOk();
        $demo = User::firstWhere('email', 'user@demo.test');
        $this->actingAs($demo)->get('/dashboard')->assertOk()->assertSee('Sisa cuti tahunan');
        $this->actingAs($demo)->get('/absensi')->assertOk();
        $this->actingAs($demo)->get('/cuti')->assertOk();
    }
}
