{{--
    Field form bersama untuk create dan edit.
    $course = null  -> mode tambah (field kosong)
    $course = Course -> mode edit (field berisi data lama)
    Pola: old('field', nilaiSaatIni) -> input terakhir user menang, jika tidak ada pakai nilai database.
--}}
<div class="card-body">
    <div class="mb-3">
        <label for="code" class="form-label">Kode Kursus</label>
        <input type="text" id="code" name="code"
               value="{{ old('code', $course?->code) }}"
               class="form-control @error('code') is-invalid @enderror">
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="name" class="form-label">Nama Kursus</label>
        <input type="text" id="name" name="name"
               value="{{ old('name', $course?->name) }}"
               class="form-control @error('name') is-invalid @enderror">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea id="description" name="description" rows="4"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $course?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="fee" class="form-label">Biaya</label>
            <input type="number" id="fee" name="fee" min="0"
                   value="{{ old('fee', $course?->fee) }}"
                   class="form-control @error('fee') is-invalid @enderror">
            @error('fee')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="quota" class="form-label">Kuota</label>
            <input type="number" id="quota" name="quota" min="1" max="500"
                   value="{{ old('quota', $course?->quota) }}"
                   class="form-control @error('quota') is-invalid @enderror">
            @error('quota')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="start_date" class="form-label">Tanggal Mulai</label>
            <input type="date" id="start_date" name="start_date"
                   value="{{ old('start_date', $course?->start_date?->format('Y-m-d')) }}"
                   class="form-control @error('start_date') is-invalid @enderror">
            @error('start_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status"
                    class="form-select @error('status') is-invalid @enderror">
                @foreach (['draft' => 'Draft', 'open' => 'Open', 'closed' => 'Closed'] as $value => $label)
                    <option value="{{ $value }}"
                        @selected(old('status', $course?->status ?? 'draft') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <hr>
    <h2 class="h6 text-uppercase text-secondary mb-3">Detail Course</h2>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="instructor" class="form-label">Instruktur</label>
            <input type="text" id="instructor" name="instructor" maxlength="100"
                   value="{{ old('instructor', $course?->instructor) }}"
                   class="form-control @error('instructor') is-invalid @enderror">
            @error('instructor')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4 mb-3">
            <label for="duration" class="form-label">Durasi</label>
            <input type="text" id="duration" name="duration" maxlength="50" placeholder="Contoh: 8 pertemuan"
                   value="{{ old('duration', $course?->duration) }}"
                   class="form-control @error('duration') is-invalid @enderror">
            @error('duration')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4 mb-3">
            <label for="level" class="form-label">Level</label>
            <select id="level" name="level" class="form-select @error('level') is-invalid @enderror">
                <option value="">-- Pilih level --</option>
                @foreach (\App\Models\Course::LEVELS as $level)
                    <option value="{{ $level }}" @selected(old('level', $course?->level) === $level)>{{ $level }}</option>
                @endforeach
            </select>
            @error('level')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="learning_points" class="form-label">Materi Pembelajaran</label>
        <textarea id="learning_points" name="learning_points" rows="4" maxlength="2000"
                  placeholder="Satu baris = satu poin materi"
                  class="form-control @error('learning_points') is-invalid @enderror">{{ old('learning_points', $course?->learning_points) }}</textarea>
        @error('learning_points')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Tulis satu poin per baris. Tampil sebagai daftar di halaman detail.</div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="cover" class="form-label">Cover Course</label>
            @if ($course?->cover_url)
                <div class="mb-2 rounded overflow-hidden border">
                    @include('partials.course-cover', ['course' => $course, 'height' => 120])
                </div>
            @endif
            <input type="file" id="cover" name="cover"
                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                   class="form-control @error('cover') is-invalid @enderror">
            @error('cover')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">JPG, PNG, atau WEBP. Maksimal 3 MB. Jika kosong, dipakai cover default.</div>
        </div>
        <div class="col-md-6 mb-3">
            <label for="icon" class="form-label">Icon Course</label>
            @if ($course)
                <div class="mb-2">@include('partials.course-icon', ['course' => $course, 'size' => 64])</div>
            @endif
            <input type="file" id="icon" name="icon"
                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                   class="form-control @error('icon') is-invalid @enderror">
            @error('icon')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">JPG, PNG, atau WEBP. Maksimal 1 MB. Format persegi disarankan.</div>
        </div>
    </div>
</div>
