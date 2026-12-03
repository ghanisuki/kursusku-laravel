@extends('layouts.app')

@section('title', 'Edit Participant - KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Edit Participant</h1>
    <a href="{{ route('participants.show', $participant) }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<form method="POST" action="{{ route('participants.update', $participant) }}" enctype="multipart/form-data"
      class="card shadow-sm" novalidate>
    @csrf
    @method('PUT')

    @include('participants._form', ['participant' => $participant])

    <div class="card-footer d-flex justify-content-end gap-2">
        <a href="{{ route('participants.show', $participant) }}" class="btn btn-outline-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>
@endsection
