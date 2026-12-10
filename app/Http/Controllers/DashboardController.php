<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Support\Carbon;

/**
 * Advanced analytics dashboard. Semua angka dan grafik berasal dari query database.
 */
class DashboardController extends Controller
{
    private const TZ = 'Asia/Jakarta';

    private const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];

    public function index()
    {
        $now = Carbon::now(self::TZ);

        $totalCourses = Course::count();
        $totalEnrollments = Enrollment::count();
        $totalQuota = (int) Course::sum('quota');

        // KPI dasar.
        $stats = [
            'courses' => $totalCourses,
            'open_courses' => Course::where('status', 'open')->count(),
            'participants' => Participant::count(),
            'enrollments' => $totalEnrollments,
        ];

        // Course dengan jumlah enrollment terbanyak (dipakai KPI "paling diminati" dan Grafik 1).
        $ranked = Course::query()
            ->withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->orderBy('name')
            ->get();

        $topCourse = $ranked->first(fn ($course) => $course->enrollments_count > 0);

        // 4 KPI tambahan.
        $kpis = [
            'enrollments_this_month' => Enrollment::whereBetween('created_at', [
                $now->copy()->startOfMonth()->utc(),
                $now->copy()->endOfMonth()->utc(),
            ])->count(),
            'top_course' => $topCourse?->name ?? '-',
            'top_course_count' => $topCourse?->enrollments_count ?? 0,
            'average_per_course' => $totalCourses > 0 ? round($totalEnrollments / $totalCourses, 1) : 0,
            'quota_usage' => $totalQuota > 0 ? round($totalEnrollments / $totalQuota * 100, 1) : 0,
        ];

        // Grafik 1: Enrollment per Course (delapan teratas).
        $perCourse = $ranked->take(8)->map(fn ($course) => [
            'id' => $course->id,
            'name' => $course->name,
            'count' => $course->enrollments_count,
        ])->values();
        $perCourseMax = max(1, (int) $perCourse->max('count'));

        // Grafik 2: Trend enrollment 6 bulan terakhir.
        $trend = collect(range(5, 0))->map(function ($ago) use ($now) {
            $month = $now->copy()->startOfMonth()->subMonths($ago);

            return [
                'label' => self::MONTHS[$month->month - 1] . ' ' . $month->year,
                'count' => Enrollment::whereBetween('created_at', [
                    $month->copy()->startOfMonth()->utc(),
                    $month->copy()->endOfMonth()->utc(),
                ])->count(),
            ];
        })->values();

        $chart = $this->lineChart($trend->all());

        // Tabel kapasitas: course yang paling penuh lebih dulu.
        $capacity = $ranked
            ->sortByDesc(fn ($course) => $course->quota > 0 ? $course->enrollments_count / $course->quota : 0)
            ->take(10)
            ->map(function ($course) {
                $remaining = max(0, $course->quota - $course->enrollments_count);
                $ratio = $course->quota > 0 ? $course->enrollments_count / $course->quota : 0;

                $note = match (true) {
                    $course->status === 'draft' => ['Draft', 'secondary'],
                    $course->status === 'closed' => ['Ditutup', 'dark'],
                    $remaining === 0 => ['Penuh', 'danger'],
                    $ratio >= 0.8 => ['Hampir penuh', 'warning'],
                    default => ['Tersedia', 'success'],
                };

                return [
                    'course' => $course,
                    'registered' => $course->enrollments_count,
                    'remaining' => $remaining,
                    'note' => $note,
                ];
            })->values();

        return view('dashboard.index', compact(
            'stats', 'kpis', 'perCourse', 'perCourseMax', 'trend', 'chart', 'capacity'
        ));
    }

    /**
     * Hitung titik-titik SVG untuk grafik garis.
     *
     * @param  array<int, array{label: string, count: int}>  $trend
     */
    private function lineChart(array $trend): array
    {
        $width = 560;
        $height = 240;
        $padX = 40;
        $padTop = 28;
        $padBottom = 40;

        $max = max(1, max(array_column($trend, 'count')));
        $n = count($trend);
        $stepX = $n > 1 ? ($width - 2 * $padX) / ($n - 1) : 0;

        $points = [];
        foreach ($trend as $i => $row) {
            $points[] = [
                'x' => round($padX + $i * $stepX, 1),
                'y' => round($padTop + ($height - $padTop - $padBottom) * (1 - $row['count'] / $max), 1),
                'label' => $row['label'],
                'count' => $row['count'],
            ];
        }

        return [
            'width' => $width,
            'height' => $height,
            'baseline' => $height - $padBottom,
            'points' => $points,
            'polyline' => collect($points)->map(fn ($p) => $p['x'] . ',' . $p['y'])->implode(' '),
        ];
    }
}
