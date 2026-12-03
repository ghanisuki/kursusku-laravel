@extends('layouts.app')

@section('title', 'Tambah Akun Staff - KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Tambah Akun Staff</h1>
    <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<form method="POST" action="{{ route('staff.store') }}" class="card shadow-sm" novalidate>
    @csrf

    @include('staff._form', ['user' => null])

    <div class="card-footer d-flex justify-content-end gap-2">
        <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">Batal</a>
        <button type="submit" class="btn btn-success">Simpan</button>
    </div>
</form>
@endsection
