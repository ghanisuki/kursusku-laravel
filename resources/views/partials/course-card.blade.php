{{-- Kartu course yang terhubung ke halaman detail publik. Param: $course (dengan enrollments_count). --}}
@php($remaining = max(0, $course->quota - ($course->enrollments_count ?? 0)))
@php($badge = ['open' => 'success', 'closed' => 'dark', 'draft' => 'warning'][$course->status] ?? 'secondary')
<a href="{{ route('catalog.show', $course) }}" class="card h-100 shadow-sm course-card text-decoration-none text-reset">
    <div class="cover-wrap">
        @include('partials.course-cover', ['course' => $course, 'height' => 150])
    </div>
    <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-2">
            @include('partials.course-icon', ['course' => $course, 'size' => 40])
            <div class="flex-grow-1">
                <span class="badge text-bg-light border">{{ $course->code }}</span>
            </div>
            <span class="badge text-bg-{{ $badge }}">{{ ucfirst($course->status) }}</span>
        </div>
        <h3 class="h5 mb-1">{{ $course->name }}</h3>
        <p class="text-secondary small mb-0">{{ \Illuminate\Support\Str::limit($course->description ?: 'Belum ada deskripsi.', 90) }}</p>
    </div>
    <div class="card-footer bg-white d-flex justify-content-between small">
        <span class="fw-semibold">Rp {{ number_format($course->fee, 0, ',', '.') }}</span>
        <span class="text-secondary">
            @if ($course->status === 'open')
                {{ $remaining }} kursi tersisa
            @else
                Mulai {{ $course->start_date?->format('d M Y') ?? '-' }}
            @endif
        </span>
    </div>
</a>
