<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Support\CourseMedia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/**
 * UAS 16 - Upload foto (cover dan icon) dan detail setiap kursus.
 * Jalankan: php artisan test --filter=CourseMediaTest
 */
class CourseMediaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    protected function tearDown(): void
    {
        // Hapus file hasil uji supaya folder uploads lokal tetap bersih.
        foreach (Course::whereNotNull('cover_path')->orWhereNotNull('icon_path')->get() as $course) {
            CourseMedia::delete($course->cover_path);
            CourseMedia::delete($course->icon_path);
        }
        parent::tearDown();
    }

    private function data(array $override = []): array
    {
        return array_merge([
            'code' => 'MED-01',
            'name' => 'Kursus Media',
            'description' => 'Uji cover dan icon.',
            'fee' => 250000,
            'quota' => 15,
            'start_date' => '2026-12-25',
            'status' => 'open',
            'instructor' => 'Pak Dosen',
            'duration' => '8 pertemuan',
            'level' => 'Pemula',
            'learning_points' => "Route\nController\nBlade",
        ], $override);
    }

    public function test_tambah_course_dengan_cover_icon_dan_detail(): void
    {
        $this->post(route('courses.store'), $this->data([
            'cover' => UploadedFile::fake()->image('cover.jpg', 800, 400),
            'icon' => UploadedFile::fake()->image('icon.png', 100, 100),
        ]))->assertRedirect(route('courses.index'));

        $course = Course::where('code', 'MED-01')->firstOrFail();
        $this->assertNotNull($course->cover_path);
        $this->assertNotNull($course->icon_path);
        $this->assertFileExists(public_path($course->cover_path));
        $this->assertSame('Pak Dosen', $course->instructor);
        $this->assertSame(['Route', 'Controller', 'Blade'], $course->learning_list);
    }

    public function test_edit_course_mengganti_gambar_dan_tampilan_berubah(): void
    {
        $course = Course::factory()->create(['code' => 'MED-02', 'name' => 'Nama Lama']);

        $this->put(route('courses.update', $course), $this->data([
            'code' => 'MED-02',
            'name' => 'Nama Baru',
            'cover' => UploadedFile::fake()->image('c1.jpg'),
        ]))->assertRedirect(route('courses.show', $course));

        $course->refresh();
        $firstCover = $course->cover_path;
        $this->assertFileExists(public_path($firstCover));

        // Ganti lagi: file lama dihapus, yang baru dipakai.
        $this->put(route('courses.update', $course), $this->data([
            'code' => 'MED-02',
            'name' => 'Nama Baru',
            'cover' => UploadedFile::fake()->image('c2.jpg'),
        ]));

        $course->refresh();
        $this->assertNotSame($firstCover, $course->cover_path);
        $this->assertFileDoesNotExist(public_path($firstCover));

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Nama Baru')
            ->assertSee($course->cover_path)
            ->assertSee('Pak Dosen')
            ->assertSee('8 pertemuan');
    }

    public function test_file_bukan_gambar_atau_terlalu_besar_ditolak(): void
    {
        $this->post(route('courses.store'), $this->data([
            'cover' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors('cover');

        $this->post(route('courses.store'), $this->data([
            'icon' => UploadedFile::fake()->image('besar.png')->size(2048),
        ]))->assertSessionHasErrors('icon');

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_course_tanpa_gambar_memakai_tampilan_default(): void
    {
        $course = Course::factory()->create(['code' => 'DEF-01', 'name' => 'Python Fundamental']);

        $this->get(route('catalog.show', $course))
            ->assertOk()
            ->assertSee('Cover default Python Fundamental', false)
            ->assertSee('Icon default Python Fundamental', false);
    }

    public function test_beranda_menampilkan_course_dari_database_dan_terhubung_ke_detail(): void
    {
        $open = Course::factory()->create(['name' => 'Course Terbuka', 'status' => 'open']);
        Course::factory()->create(['name' => 'Course Rahasia Draft', 'status' => 'draft']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Course Terbuka')
            ->assertSee(route('catalog.show', $open), false)
            ->assertDontSee('Course Rahasia Draft');
    }

    public function test_katalog_dan_halaman_detail_publik(): void
    {
        $open = Course::factory()->create(['name' => 'Laravel Publik', 'status' => 'open', 'instructor' => 'Bu Dosen']);
        $draft = Course::factory()->create(['name' => 'Masih Draft', 'status' => 'draft']);

        auth()->logout();

        $this->get(route('catalog.index'))->assertOk()->assertSee('Laravel Publik')->assertDontSee('Masih Draft');
        $this->get(route('catalog.show', $open))
            ->assertOk()
            ->assertSee('Bu Dosen')
            ->assertSee(route('registration.create', ['course' => $open->id]), false);
        $this->get(route('catalog.show', $draft))->assertNotFound();
    }

    public function test_form_registrasi_memilih_course_dari_tombol_katalog(): void
    {
        $course = Course::factory()->create(['name' => 'Preselect Course', 'status' => 'open']);

        auth()->logout();

        $this->get(route('registration.create', ['course' => $course->id]))
            ->assertOk()
            ->assertSee('value="' . $course->id . '" selected', false);
    }

    public function test_breadcrumb_menghubungkan_halaman_ke_beranda(): void
    {
        $course = Course::factory()->create();

        $this->get(route('courses.show', $course))->assertOk()->assertSee('breadcrumb-item', false)->assertSee(route('home'), false);
        $this->get(route('dashboard'))->assertOk()->assertSee('Kembali ke Beranda');
    }

    public function test_hapus_course_menghapus_file_gambar(): void
    {
        $this->post(route('courses.store'), $this->data([
            'cover' => UploadedFile::fake()->image('cover.jpg'),
        ]));
        $course = Course::where('code', 'MED-01')->firstOrFail();
        $path = public_path($course->cover_path);
        $this->assertTrue(File::exists($path));

        $this->delete(route('courses.destroy', $course))->assertRedirect();

        $this->assertFalse(File::exists($path));
    }
}
