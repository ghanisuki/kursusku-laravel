@extends('layouts.app')

@section('title', 'Daftar Course - KursusKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="mb-3">
            <h1 class="h3 mb-1">Pendaftaran Course</h1>
            <p class="text-muted mb-0">Isi formulir berikut untuk mendaftar. Tidak perlu login.</p>
        </div>

        <form method="POST" action="{{ route('registration.store') }}" enctype="multipart/form-data"
              class="card shadow-sm" novalidate>
            @csrf

            <div class="card-body">
                @if ($courses->isEmpty())
                    <div class="alert alert-warning">
                        Saat ini belum ada course yang dibuka untuk pendaftaran.
                    </div>
                @endif

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Masukkan nama Anda" autocomplete="name" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label fw-semibold">Nomor HP <span class="text-danger">*</span></label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                           class="form-control @error('phone') is-invalid @enderror"
                           placeholder="Contoh: 081234567890" autocomplete="tel" required>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="nama@domain.com" autocomplete="email" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Jika email sudah pernah terdaftar, data participant lama dipakai.</div>
                </div>

                <div class="mb-3">
                    <label for="photo" class="form-label fw-semibold">Foto (opsional)</label>
                    <input type="file" id="photo" name="photo"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           class="form-control @error('photo') is-invalid @enderror">
                    @error('photo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                </div>

                <div class="mb-3">
                    <label for="course_id" class="form-label fw-semibold">Pilihan Kursus <span class="text-danger">*</span></label>
                    <select name="course_id" id="course_id"
                            class="form-select @error('course_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Program Kursus --</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected(old('course_id', request('course')) == $course->id)>
                                {{ $course->code }} - {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('course_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Hanya course yang berstatus open yang tampil.</div>
                </div>

                {{-- Diisi oleh Ajax (resources/js/app.js) saat course dipilih --}}
                <div id="availability" class="alert alert-secondary mb-0">
                    Pilih kursus untuk melihat sisa kursi.
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-success">Daftar Sekarang</button>
            </div>
        </form>
    </div>
</div>
@endsection