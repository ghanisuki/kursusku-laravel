{{-- $participant = null -> tambah, $participant = Participant -> edit --}}
<div class="card-body">
    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $participant?->name) }}"
                   class="form-control @error('name') is-invalid @enderror" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email', $participant?->email) }}"
                   class="form-control @error('email') is-invalid @enderror" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="phone" class="form-label fw-semibold">No. HP</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $participant?->phone) }}"
                   class="form-control @error('phone') is-invalid @enderror"
                   placeholder="Contoh: 081234567890">
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="photo" class="form-label fw-semibold">
                {{ $participant ? 'Ganti Foto' : 'Foto' }}
            </label>

            @if ($participant)
                <div class="d-flex align-items-center gap-3 mb-2">
                    @include('partials.avatar', ['participant' => $participant, 'size' => 64])
                    <span class="text-muted small">
                        {{ $participant->photo_url ? 'Foto saat ini' : 'Belum ada foto, avatar default dipakai' }}
                    </span>
                </div>
            @endif

            <input type="file" id="photo" name="photo"
                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                   class="form-control @error('photo') is-invalid @enderror">
            @error('photo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB. Kosongkan jika tidak ingin mengubah foto.</div>
        </div>
    </div>
</div>
