@extends('layouts.app')

@section('title', 'Katalog Course - KursusKu')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">Katalog Course</h1>
        <p class="text-muted mb-0">Pilih course, lihat detailnya, lalu daftar.</p>
    </div>
    <a href="{{ route('registration.create') }}" class="btn btn-success">Daftar Course</a>
</div>

<form method="GET" action="{{ route('catalog.index') }}" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="search" name="q" value="{{ $search }}" class="form-control"
               placeholder="Cari kode atau nama course" autocomplete="off">
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="row g-3 mb-3">
    @forelse ($courses as $course)
        <div class="col-md-6 col-lg-4">
            @include('partials.course-card', ['course' => $course])
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-secondary mb-0">Tidak ada course yang sesuai pencarian.</div>
        </div>
    @endforelse
</div>

{{ $courses->links() }}
@endsection
