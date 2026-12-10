@extends('layouts.app')

@section('title', 'Detail Kursus - KursusKu')

@section('content')
@php($remaining = max(0, $course->quota - $course->enrollments->count()))

<div class="card shadow-sm overflow-hidden mb-4">
    <div class="rounded-top overflow-hidden">
        @include('partials.course-cover', ['course' => $course, 'height' => 220])
    </div>
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                @include('partials.course-icon', ['course' => $course, 'size' => 64])
                <div>
                    <h1 class="h3 mb-1">Detail Kursus</h1>
                    <p class="text-muted mb-0">{{ $course->code }} - {{ $course->name }}</p>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Kembali</a>
                <a href="{{ route('catalog.show', $course) }}" class="btn btn-outline-success">Lihat di Beranda/Katalog</a>
                <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">Edit</a>
                @if (auth()->user()?->isAdmin())
                    <form method="POST" action="{{ route('courses.destroy', $course) }}"
                          onsubmit="return confirm('Hapus kursus ini? Enrollment yang terkait ikut terhapus (cascade).')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">Hapus</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Kode</dt>
            <dd class="col-sm-9">{{ $course->code }}</dd>

            <dt class="col-sm-3">Nama</dt>
            <dd class="col-sm-9">{{ $course->name }}</dd>

            <dt class="col-sm-3">Deskripsi</dt>
            <dd class="col-sm-9">{{ $course->description ?: '-' }}</dd>

            <dt class="col-sm-3">Biaya</dt>
            <dd class="col-sm-9">Rp {{ number_format($course->fee, 0, ',', '.') }}</dd>

            <dt class="col-sm-3">Kuota</dt>
            <dd class="col-sm-9">{{ $course->quota }} peserta ({{ $remaining }} kursi tersisa)</dd>

            <dt class="col-sm-3">Tanggal Mulai</dt>
            <dd class="col-sm-9">{{ $course->start_date?->format('d-m-Y') ?? '-' }}</dd>

            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">{{ ucfirst($course->status) }}</dd>

            <dt class="col-sm-3">Instruktur</dt>
            <dd class="col-sm-9">{{ $course->instructor ?: '-' }}</dd>

            <dt class="col-sm-3">Durasi</dt>
            <dd class="col-sm-9">{{ $course->duration ?: '-' }}</dd>

            <dt class="col-sm-3">Level</dt>
            <dd class="col-sm-9">{{ $course->level ?: '-' }}</dd>

            <dt class="col-sm-3">Materi</dt>
            <dd class="col-sm-9 mb-0">
                @if (count($course->learning_list))
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($course->learning_list as $point)
                            <span class="badge rounded-pill text-bg-light border fw-medium px-3 py-2">
                                <span class="text-success">&bull;</span> {{ $point }}
                            </span>
                        @endforeach
                    </div>
                @else
                    -
                @endif
            </dd>
        </dl>
    </div>
</div>

<div class="card shadow-sm mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Peserta Terdaftar ({{ $course->enrollments->count() }} dari {{ $course->quota }} kursi)</span>
        <a href="{{ route('enrollments.create') }}" class="btn btn-sm btn-success">Tambah Enrollment</a>
    </div>
    <ul class="list-group list-group-flush">
        @forelse ($course->enrollments as $enrollment)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span class="d-flex align-items-center gap-2">
                    @include('partials.avatar', ['participant' => $enrollment->participant, 'size' => 32])
                    <span>{{ $enrollment->participant->name }}
                        <span class="text-muted small">{{ $enrollment->participant->email }}</span></span>
                </span>
                <span class="badge text-bg-success">{{ $enrollment->status }}</span>
            </li>
        @empty
            <li class="list-group-item text-muted">Belum ada peserta.</li>
        @endforelse
    </ul>
</div>
@endsection
