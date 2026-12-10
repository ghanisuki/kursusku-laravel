<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * UAS 16 - Semua halaman utama terbuka tanpa error dan saling terhubung ke Beranda.
 * Jalankan: php artisan test --filter=PagesSmokeTest
 */
class PagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_semua_halaman_staff_terbuka_dan_memuat_link_beranda(): void
    {
        $course = Course::factory()->create(['learning_points' => "A\nB"]);
        $participant = Participant::factory()->create();
        Enrollment::create(['participant_id' => $participant->id, 'course_id' => $course->id]);

        $pages = [
            route('home'),
            route('catalog.index'),
            route('catalog.show', $course),
            route('dashboard'),
            route('activity-logs.index'),
            route('courses.index'),
            route('courses.create'),
            route('courses.show', $course),
            route('courses.edit', $course),
            route('participants.index'),
            route('participants.show', $participant),
            route('enrollments.index'),
            route('enrollments.create'),
            route('staff.index'),
            route('registration.create'),
        ];

        foreach ($pages as $url) {
            $this->get($url)->assertOk()->assertSee(route('home'), false);
        }
    }

    public function test_navbar_staff_memuat_semua_menu(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('dashboard'), false)
            ->assertSee(route('courses.index'), false)
            ->assertSee(route('participants.index'), false)
            ->assertSee(route('enrollments.index'), false)
            ->assertSee(route('activity-logs.index'), false)
            ->assertSee(route('staff.index'), false)
            ->assertSee(route('catalog.index'), false);
    }
}
