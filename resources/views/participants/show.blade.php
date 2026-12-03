@extends('layouts.app')

@section('title', 'Detail Participant - KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Detail Participant</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Kembali</a>
        <a href="{{ route('participants.edit', $participant) }}" class="btn btn-primary">Edit</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex flex-wrap gap-4 align-items-start">
            <div>
                @include('partials.avatar', ['participant' => $participant, 'size' => 120])
            </div>
            <dl class="row mb-0 flex-grow-1">
                <dt class="col-sm-3">Nama</dt>
                <dd class="col-sm-9">{{ $participant->name }}</dd>

                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9">{{ $participant->email }}</dd>

                <dt class="col-sm-3">No. HP</dt>
                <dd class="col-sm-9">{{ $participant->phone ?: '-' }}</dd>

                <dt class="col-sm-3">Foto</dt>
                <dd class="col-sm-9">{{ $participant->photo_url ? 'Tersedia' : 'Belum ada (avatar default)' }}</dd>
            </dl>
        </div>
    </div>
</div>

<div class="card shadow-sm mt-4">
    <div class="card-header fw-semibold">Course yang Diikuti ({{ $participant->enrollments->count() }})</div>
    <ul class="list-group list-group-flush">
        @forelse ($participant->enrollments as $enrollment)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>{{ $enrollment->course->name }}
                    <span class="text-muted small">{{ $enrollment->course->code }}</span></span>
                <span class="badge text-bg-success">{{ $enrollment->status }}</span>
            </li>
        @empty
            <li class="list-group-item text-muted">Belum mengikuti course.</li>
        @endforelse
    </ul>
</div>
@endsection
