@extends('layouts.app')

@section('title', 'Beranda - KursusKu')

@section('content')
<section class="py-4 py-lg-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge text-bg-success mb-3">
                Kursus teknologi untuk mahasiswa
            </span>
            <h1 class="display-5 fw-bold">
                Belajar lebih terarah bersama KursusKu
            </h1>
            <p class="lead text-secondary">
                Pilih kursus, cek ketersediaan kursi, lalu isi formulir pendaftaran.
            </p>
            <a href="{{ route('registration.create') }}" class="btn btn-success">
                Daftar Kursus
            </a>
        </div>
        <div class="col-lg-5">
            <img src="{{ asset('images/hero-kursus.jpg') }}"
                 class="img-fluid rounded-4 shadow-sm"
                 alt="Ilustrasi kelas KursusKu">
        </div>
    </div>
</section>

@auth
    @if (auth()->user()->isStaff())
        <section class="pb-4">
            <div class="card shadow-sm border-success">
                <div class="card-body d-flex flex-wrap align-items-center gap-2">
                    <span class="fw-semibold me-2">Panel Staff:</span>
                    <a href="{{ route('dashboard') }}" class="btn btn-success btn-sm">Dashboard</a>
                    <a href="{{ route('courses.index') }}" class="btn btn-outline-dark btn-sm">Course</a>
                    <a href="{{ route('participants.index') }}" class="btn btn-outline-dark btn-sm">Participant</a>
                    <a href="{{ route('enrollments.index') }}" class="btn btn-outline-dark btn-sm">Enrollment</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-dark btn-sm">Audit Log</a>
                        <a href="{{ route('staff.index') }}" class="btn btn-outline-dark btn-sm">Akun Staff</a>
                    @endif
                </div>
            </div>
        </section>
    @endif
@endauth

<section class="pb-4">
    <h2 class="h4 fw-bold mb-3">Ringkasan Data</h2>
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <a href="{{ route('courses.index') }}" class="card h-100 shadow-sm text-decoration-none">
                <div class="card-body">
                    <div class="text-secondary small">Total Course</div>
                    <div class="display-6 fw-bold text-dark">{{ $stats['courses'] }}</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('courses.index', ['status' => 'open']) }}" class="card h-100 shadow-sm text-decoration-none">
                <div class="card-body">
                    <div class="text-secondary small">Course Open</div>
                    <div class="display-6 fw-bold text-success">{{ $stats['open_courses'] }}</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="text-secondary small">Participant</div>
                    <div class="display-6 fw-bold text-dark">{{ $stats['participants'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('enrollments.index') }}" class="card h-100 shadow-sm text-decoration-none">
                <div class="card-body">
                    <div class="text-secondary small">Enrollment</div>
                    <div class="display-6 fw-bold text-dark">{{ $stats['enrollments'] }}</div>
                </div>
            </a>
        </div>
    </div>
</section>

<section class="pb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 fw-bold mb-0">Program Belajar Unggulan</h2>
        <a href="{{ route('catalog.index') }}" class="btn btn-outline-success btn-sm">Lihat Semua Course</a>
    </div>
    <div class="row g-3">
        @forelse ($courses as $course)
            <div class="col-md-6 col-lg-4">
                @include('partials.course-card', ['course' => $course])
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary mb-0">Belum ada course yang ditampilkan.</div>
            </div>
        @endforelse
    </div>
</section>
@endsection
