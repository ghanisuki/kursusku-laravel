<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * UAS 16 - Advanced analytics dashboard (KPI dan grafik dari database).
 * Jalankan: php artisan test --filter=DashboardTest
 */
class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function enroll(Course $course, int $howMany): void
    {
        Participant::factory()->count($howMany)->create()->each(
            fn ($p) => Enrollment::create(['participant_id' => $p->id, 'course_id' => $course->id])
        );
    }

    public function test_dashboard_terbuka_saat_database_kosong(): void
    {
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Enrollment per Course')
            ->assertSee('Trend Enrollment 6 Bulan');
    }

    public function test_kpi_berasal_dari_database(): void
    {
        $ajax = Course::factory()->create(['name' => 'Ajax Belajar', 'quota' => 10]);
        $php = Course::factory()->create(['name' => 'PHP Dasar', 'quota' => 10]);
        $this->enroll($ajax, 3);
        $this->enroll($php, 1);

        $response = $this->get(route('dashboard'))->assertOk();

        $this->assertSame(2, $response->viewData('stats')['courses']);
        $this->assertSame(4, $response->viewData('stats')['enrollments']);

        $kpis = $response->viewData('kpis');
        $this->assertSame(4, $kpis['enrollments_this_month']);
        $this->assertSame('Ajax Belajar', $kpis['top_course']);
        $this->assertEquals(2.0, $kpis['average_per_course']);   // 4 enrollment / 2 course
        $this->assertEquals(20.0, $kpis['quota_usage']);         // 4 dari total kuota 20
    }

    public function test_grafik_1_enrollment_per_course_sesuai_database(): void
    {
        $a = Course::factory()->create(['name' => 'Course A']);
        $b = Course::factory()->create(['name' => 'Course B']);
        $this->enroll($a, 1);
        $this->enroll($b, 4);

        $perCourse = $this->get(route('dashboard'))->viewData('perCourse');

        $this->assertSame('Course B', $perCourse[0]['name']);
        $this->assertSame(4, $perCourse[0]['count']);
        $this->assertSame('Course A', $perCourse[1]['name']);
        $this->assertSame(1, $perCourse[1]['count']);
    }

    public function test_grafik_2_trend_enam_bulan_sesuai_database(): void
    {
        $course = Course::factory()->create(['quota' => 50]);
        $this->enroll($course, 2); // bulan ini

        $old = Participant::factory()->create();
        $enrollment = Enrollment::create(['participant_id' => $old->id, 'course_id' => $course->id]);
        $enrollment->forceFill(['created_at' => now('Asia/Jakarta')->subMonthsNoOverflow(2)->utc()])->save();

        $trend = $this->get(route('dashboard'))->viewData('trend');

        $this->assertCount(6, $trend);
        $this->assertSame(2, $trend[5]['count']);   // bulan ini
        $this->assertSame(1, $trend[3]['count']);   // dua bulan lalu
        $this->assertSame(0, $trend[0]['count']);
    }

    public function test_data_database_berubah_dashboard_ikut_berubah(): void
    {
        $course = Course::factory()->create(['name' => 'Course Berubah', 'quota' => 10]);

        $before = $this->get(route('dashboard'))->viewData('stats')['enrollments'];
        $this->enroll($course, 2);
        $after = $this->get(route('dashboard'))->viewData('stats')['enrollments'];

        $this->assertSame(0, $before);
        $this->assertSame(2, $after);
    }

    public function test_operator_boleh_dan_tamu_ditolak(): void
    {
        $operator = User::factory()->create(['username' => 'opr-dash', 'role' => 'operator', 'status' => 'active']);

        $this->actingAs($operator)->get(route('dashboard'))->assertOk();

        auth()->logout();
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }
}
