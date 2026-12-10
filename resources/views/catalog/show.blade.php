@extends('layouts.app')

@section('title', $course->name . ' - KursusKu')

@section('content')
@php($remaining = max(0, $course->quota - $course->enrollments_count))
@php($badge = ['open' => 'success', 'closed' => 'dark', 'draft' => 'warning'][$course->status] ?? 'secondary')
@php($canRegister = $course->status === 'open' && $remaining > 0)

<div class="card shadow-sm overflow-hidden mb-4">
    <div class="row g-0">
        <div class="col-lg-6 p-4 d-flex flex-column justify-content-center">
            <div class="d-flex align-items-center gap-3 mb-3">
                @include('partials.course-icon', ['course' => $course, 'size' => 64])
                <div>
                    <span class="badge text-bg-{{ $badge }}">{{ ucfirst($course->status) }}</span>
                    <div class="small text-muted mt-1">{{ $course->code }}</div>
                </div>
            </div>
            <h1 class="display-6 fw-bold">{{ $course->name }}</h1>
            <p class="text-secondary">{{ $course->description ?: 'Belum ada deskripsi.' }}</p>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary">Kembali ke Katalog</a>
                @if ($canRegister)
                    <a href="{{ route('registration.create', ['course' => $course->id]) }}" class="btn btn-success">Daftar Course Ini</a>
                @else
                    <button type="button" class="btn btn-secondary" disabled>
                        {{ $course->status === 'open' ? 'Kuota penuh' : 'Pendaftaran tidak dibuka' }}
                    </button>
                @endif
                @auth
                    @if (auth()->user()->isStaff())
                        <a href="{{ route('courses.show', $course) }}" class="btn btn-outline-dark">Kelola (Staff)</a>
                    @endif
                @endauth
            </div>
        </div>
        <div class="col-lg-6">
            @include('partials.course-cover', ['course' => $course, 'height' => 340])
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5">Materi Pembelajaran</h2>
                @if (count($course->learning_list))
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($course->learning_list as $point)
                            <span class="badge rounded-pill text-bg-light border fw-medium px-3 py-2">
                                <span class="text-success">&bull;</span> {{ $point }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">Rincian materi belum diisi.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5">Detail Course</h2>
                <dl class="mb-0">
                    <dt>Biaya</dt>
                    <dd>Rp {{ number_format($course->fee, 0, ',', '.') }}</dd>
                    <dt>Kuota</dt>
                    <dd>{{ $course->quota }} peserta ({{ $remaining }} kursi tersisa)</dd>
                    <dt>Tanggal Mulai</dt>
                    <dd>{{ $course->start_date?->format('d-m-Y') ?? '-' }}</dd>
                    <dt>Instruktur</dt>
                    <dd>{{ $course->instructor ?: '-' }}</dd>
                    <dt>Durasi</dt>
                    <dd>{{ $course->duration ?: '-' }}</dd>
                    <dt>Level</dt>
                    <dd class="mb-0">{{ $course->level ?: '-' }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
