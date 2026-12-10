<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

/**
 * Katalog course untuk publik (tanpa login). Course draft tidak ditampilkan.
 */
class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';

        $courses = Course::query()
            ->withCount('enrollments')
            ->where('status', '!=', 'draft')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('catalog.index', compact('courses', 'search'));
    }

    public function show(Course $course)
    {
        // Draft hanya boleh dilihat staff.
        abort_if($course->status === 'draft' && ! auth()->user()?->isStaff(), 404);

        $course->loadCount('enrollments');

        return view('catalog.show', compact('course'));
    }
}
