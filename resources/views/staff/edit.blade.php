@extends('layouts.app')

@section('title', 'Edit Akun Staff - KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Edit Akun Staff</h1>
    <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<form method="POST" action="{{ route('staff.update', $user) }}" class="card shadow-sm" novalidate>
    @csrf
    @method('PUT')

    @include('staff._form', ['user' => $user])

    <div class="card-footer d-flex justify-content-end gap-2">
        <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>
@endsection
