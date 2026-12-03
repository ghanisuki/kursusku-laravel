@extends('layouts.app')

@section('title', 'Participant - KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-1">Participant</h1>
        <p class="text-muted small mb-0">
            Admin dan Operator dapat menambah dan mengedit participant. Hapus hanya untuk Admin.
        </p>
    </div>
    <a href="{{ route('participants.create') }}" class="btn btn-success">Tambah Participant</a>
</div>

<form method="GET" action="{{ route('participants.index') }}" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="search" name="q" value="{{ $search }}" class="form-control"
               placeholder="Cari nama atau email" autocomplete="off">
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered align-middle bg-white">
        <thead class="table-dark">
            <tr>
                <th style="width: 70px;">Foto</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No. HP</th>
                <th>Course</th>
                <th class="text-nowrap">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($participants as $participant)
                <tr>
                    <td class="text-center">
                        @include('partials.avatar', ['participant' => $participant, 'size' => 44])
                    </td>
                    <td>{{ $participant->name }}</td>
                    <td>{{ $participant->email }}</td>
                    <td>{{ $participant->phone ?: '-' }}</td>
                    <td>{{ $participant->enrollments_count }}</td>
                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            <a href="{{ route('participants.show', $participant) }}"
                               class="btn btn-sm btn-outline-primary">Detail</a>
                            <a href="{{ route('participants.edit', $participant) }}"
                               class="btn btn-sm btn-outline-warning">Edit</a>

                            @if (auth()->user()->isAdmin())
                                <form method="POST"
                                      action="{{ route('participants.destroy', $participant) }}"
                                      onsubmit="return confirm('Hapus participant ini? Enrollment yang terkait ikut terhapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada participant.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="text-muted small">
        @if ($participants->total() > 0)
            Menampilkan {{ $participants->firstItem() }}–{{ $participants->lastItem() }}
            dari {{ $participants->total() }} participant
        @else
            0 participant ditemukan
        @endif
    </div>
    <div>{{ $participants->links() }}</div>
</div>
@endsection
