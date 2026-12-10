<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;

class HomeController extends Controller
{
    public function index()
    {
        $siteName = 'KursusKu';

        // Course dari database (bukan draft) untuk kartu di beranda.
        $courses = Course::query()
            ->withCount('enrollments')
            ->where('status', '!=', 'draft')
            ->latest()
            ->take(6)
            ->get();

        // Ringkasan data (dashboard count, Milestone 13).
        $stats = [
            'courses' => Course::count(),
            'open_courses' => Course::where('status', 'open')->count(),
            'participants' => Participant::count(),
            'enrollments' => Enrollment::count(),
        ];

        return view('home', compact('siteName', 'courses', 'stats'));
    }
}
