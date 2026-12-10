<?php

namespace App\Console\Commands;

use App\Models\Course;
use Illuminate\Console\Command;

class GenerateCourseIcons extends Command
{
    protected $signature = 'courses:icons {--force : Timpa icon yang sudah ada} {--dry : Hanya tampilkan rencana, tanpa menyimpan}';

    protected $description = 'Memasang icon otomatis ke setiap course sesuai namanya';

    /** Urutan pengecekan family: pola nama => nama file icon. */
    private array $families = [
        'laravel'   => '/\blaravel\b/',
        'php'       => '/\bphp\b/',
        'jquery'    => '/\bjquery\b|\bajax\b/',
        'js'        => '/\bjavascript\b|\bjs\b/',
        'db'        => '/\bmysql\b|basis data|\bsql\b/',
        'git'       => '/\bgit\b|\bgithub\b/',
        'bootstrap' => '/\bbootstrap\b/',
        'api'       => '/\brest\b|\bapi\b/',
        'web'       => '/\bweb\b/',
    ];

    private array $variants = [
        'web'     => ['aksesibilitas', 'responsif', 'lanjutan', 'dasar'],
        'laravel' => ['controller', 'routing', 'lanjutan', 'dasar'],
        'php'     => ['oop', 'lanjutan', 'dasar'],
        'js'      => ['fetch', 'event', 'dom', 'dasar'],
        'db'      => ['index', 'join', 'query', 'dasar'],
    ];

    public function handle(): int
    {
        $srcDir = resource_path('course-icons');

        // Pakai folder yang sama dengan icon hasil upload form (kalau ada), supaya konsisten.
        $sample = Course::whereNotNull('icon_path')->where('icon_path', 'not like', '%auto-%')->first();
        $dir = 'uploads/courses';
        if ($sample) {
            if (! is_file(public_path($sample->icon_path))) {
                $this->error("File icon contoh tidak ditemukan di folder public: {$sample->icon_path}. Dibatalkan, tidak ada yang diubah.");
                return self::FAILURE;
            }
            $d = trim(str_replace('\\', '/', dirname($sample->icon_path)), './');
            $dir = $d !== '' ? $d : $dir;
        }
        $this->info("Folder tujuan: public/{$dir}");
        if (! $this->option('dry') && ! is_dir(public_path($dir))) {
            mkdir(public_path($dir), 0775, true);
        }

        $done = 0;
        $skipped = [];

        foreach (Course::orderBy('id')->get() as $course) {
            if ($course->icon_path && ! $this->option('force')) {
                $this->line("- lewati (sudah punya icon): {$course->name}");
                continue;
            }

            $file = $this->pickFile(mb_strtolower($course->name), $srcDir);
            if (! $file) {
                $skipped[] = $course->name;
                continue;
            }

            $this->line("+ {$course->name}  =>  {$file}");
            if ($this->option('dry')) {
                continue;
            }

            $path = "{$dir}/auto-{$course->id}-{$file}";
            copy("{$srcDir}/{$file}", public_path($path));
            $course->forceFill(['icon_path' => $path])->saveQuietly();
            $done++;
        }

        $this->info("Selesai. {$done} course diperbarui.");
        if ($skipped) {
            $this->warn('Tidak ada icon yang cocok (tetap memakai inisial): ' . implode(', ', $skipped));
        }

        return self::SUCCESS;
    }

    private function pickFile(string $name, string $srcDir): ?string
    {
        foreach ($this->families as $family => $pattern) {
            if (! preg_match($pattern, $name)) {
                continue;
            }
            foreach ($this->variants[$family] ?? [] as $variant) {
                if (preg_match('/\b' . $variant . '\b/', $name) && is_file("{$srcDir}/{$family}-{$variant}.png")) {
                    return "{$family}-{$variant}.png";
                }
            }
            return is_file("{$srcDir}/{$family}.png") ? "{$family}.png" : null;
        }
        return null;
    }
}
