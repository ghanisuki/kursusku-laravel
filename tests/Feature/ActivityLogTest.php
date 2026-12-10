<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * UAS 16 - Audit log aktivitas staff.
 * Jalankan: php artisan test --filter=ActivityLogTest
 */
class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function staff(string $role, string $name): User
    {
        return User::factory()->create([
            'name' => $name,
            'username' => strtolower($role) . '-' . uniqid(),
            'role' => $role,
            'status' => 'active',
        ]);
    }

    private function courseData(array $override = []): array
    {
        return array_merge([
            'code' => 'LOG-01',
            'name' => 'Kursus Log',
            'description' => 'Uji audit log.',
            'fee' => 100000,
            'quota' => 10,
            'start_date' => '2026-12-20',
            'status' => 'open',
        ], $override);
    }

    public function test_admin_membuat_course_tercatat_create(): void
    {
        $admin = $this->staff('admin', 'Admin Uji');

        $this->actingAs($admin)->post(route('courses.store'), $this->courseData())->assertRedirect();

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'create',
            'module' => 'Course',
            'user_id' => $admin->id,
            'user_name' => 'Admin Uji',
        ]);
    }

    public function test_admin_mengubah_participant_tercatat_update(): void
    {
        $admin = $this->staff('admin', 'Admin Uji');
        $participant = Participant::factory()->create(['name' => 'Budi']);

        $this->actingAs($admin)->put(route('participants.update', $participant), [
            'name' => 'Budi Baru',
            'email' => $participant->email,
            'phone' => '08123456789',
        ])->assertRedirect();

        $log = ActivityLog::where('action', 'update')->where('module', 'Participant')->firstOrFail();
        $this->assertSame($participant->id, $log->record_id);
        $this->assertStringContainsString('Budi Baru', $log->description);
        $this->assertStringContainsString('name', $log->description);
    }

    public function test_admin_menghapus_data_tercatat_delete(): void
    {
        $admin = $this->staff('admin', 'Admin Uji');
        $course = Course::factory()->create(['code' => 'DEL-01', 'name' => 'Akan Dihapus']);
        $participant = Participant::factory()->create(['name' => 'Akan Hilang']);

        $this->actingAs($admin)->delete(route('courses.destroy', $course))->assertRedirect();
        $this->actingAs($admin)->delete(route('participants.destroy', $participant))->assertRedirect();

        $this->assertDatabaseHas('activity_logs', ['action' => 'delete', 'module' => 'Course', 'record_id' => $course->id]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'delete', 'module' => 'Participant', 'record_id' => $participant->id]);
    }

    public function test_aktivitas_operator_mencatat_nama_operator(): void
    {
        $operator = $this->staff('operator', 'Operator Sari');

        $this->actingAs($operator)->post(route('courses.store'), $this->courseData(['code' => 'OPR-01']))->assertRedirect();

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'create',
            'module' => 'Course',
            'user_id' => $operator->id,
            'user_name' => 'Operator Sari',
            'user_role' => 'operator',
        ]);
    }

    public function test_enrollment_dan_pendaftaran_publik_tercatat(): void
    {
        $admin = $this->staff('admin', 'Admin Uji');
        $course = Course::factory()->create(['name' => 'Bootstrap Dasar']);
        $participant = Participant::factory()->create(['name' => 'Eka Putri']);

        $this->actingAs($admin)->post(route('enrollments.store'), [
            'participant_id' => $participant->id,
            'course_id' => $course->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('activity_logs', [
            'module' => 'Enrollment',
            'action' => 'create',
            'description' => 'Mendaftarkan Eka Putri ke Course Bootstrap Dasar.',
        ]);

        // Visitor (tanpa login) mendaftar lewat form publik.
        auth()->logout();
        $this->post(route('registration.store'), [
            'course_id' => $course->id,
            'name' => 'Visitor Baru',
            'email' => 'visitor@example.test',
            'phone' => '08111111111',
        ])->assertRedirect();

        $this->assertDatabaseHas('activity_logs', [
            'module' => 'Enrollment',
            'user_id' => null,
            'user_role' => 'visitor',
        ]);
    }

    public function test_log_bisa_difilter(): void
    {
        $admin = $this->staff('admin', 'Admin Uji');
        $operator = $this->staff('operator', 'Operator Sari');

        $this->actingAs($admin)->post(route('courses.store'), $this->courseData(['code' => 'A-1', 'name' => 'Kursus Alfa']));
        $this->actingAs($operator)->post(route('participants.store'), ['name' => 'Peserta Beta', 'email' => 'beta@example.test']);
        $course = Course::where('code', 'A-1')->first();
        $this->actingAs($admin)->delete(route('courses.destroy', $course));

        // Filter action
        $this->actingAs($admin)->get(route('activity-logs.index', ['action' => 'delete']))
            ->assertOk()->assertSee('Menghapus Course')->assertDontSee('Peserta Beta');

        // Filter module
        $this->actingAs($admin)->get(route('activity-logs.index', ['module' => 'Participant']))
            ->assertOk()->assertSee('Peserta Beta')->assertDontSee('Kursus Alfa');

        // Filter user (nama operator)
        $this->actingAs($admin)->get(route('activity-logs.index', ['user' => $operator->id]))
            ->assertOk()->assertSee('Peserta Beta')->assertDontSee('Kursus Alfa');

        // Filter tanggal: hari ini ada, kemarin kosong
        $today = now('Asia/Jakarta')->toDateString();
        $yesterday = now('Asia/Jakarta')->subDay()->toDateString();
        $this->actingAs($admin)->get(route('activity-logs.index', ['date' => $today]))
            ->assertOk()->assertSee('Peserta Beta');
        $this->actingAs($admin)->get(route('activity-logs.index', ['date' => $yesterday]))
            ->assertOk()->assertSee('Tidak ada aktivitas')->assertDontSee('Peserta Beta');
    }

    public function test_filter_tidak_valid_diabaikan_tanpa_error(): void
    {
        $admin = $this->staff('admin', 'Admin Uji');

        $this->actingAs($admin)
            ->get(route('activity-logs.index', ['action' => 'hack', 'module' => ['x'], 'user' => 'abc', 'date' => '2026-99-99']))
            ->assertOk();
    }

    public function test_operator_dan_tamu_tidak_boleh_membuka_audit_log(): void
    {
        $operator = $this->staff('operator', 'Operator Sari');

        $this->actingAs($operator)->get(route('activity-logs.index'))->assertForbidden();

        auth()->logout();
        $this->get(route('activity-logs.index'))->assertRedirect(route('login'));
    }
}
