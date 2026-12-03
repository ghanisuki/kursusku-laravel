{{-- $user = null -> tambah akun, $user = User -> edit akun --}}
@php($editingSelf = $user && auth()->id() === $user->id)
<div class="card-body">
    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $user?->name) }}"
                   class="form-control @error('name') is-invalid @enderror" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="username" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
            <input type="text" id="username" name="username" value="{{ old('username', $user?->username) }}"
                   class="form-control @error('username') is-invalid @enderror" required>
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="email" class="form-label fw-semibold">Email Login <span class="text-danger">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email', $user?->email) }}"
                   class="form-control @error('email') is-invalid @enderror" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="role" class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
            <select id="role" name="role" class="form-select @error('role') is-invalid @enderror"
                    @disabled($editingSelf)>
                @foreach (['operator' => 'Operator', 'admin' => 'Admin'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', $user?->role ?? 'operator') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @if ($editingSelf)
                <input type="hidden" name="role" value="{{ $user->role }}">
                <div class="form-text">Role akun sendiri tidak bisa diubah.</div>
            @endif
            @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror"
                    @disabled($editingSelf)>
                @foreach (['active' => 'Aktif', 'inactive' => 'Nonaktif'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $user?->status ?? 'active') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @if ($editingSelf)
                <input type="hidden" name="status" value="{{ $user->status }}">
                <div class="form-text">Status akun sendiri tidak bisa diubah.</div>
            @endif
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="password" class="form-label fw-semibold">
                Password @unless ($user)<span class="text-danger">*</span>@endunless
            </label>
            <div class="input-group">
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       autocomplete="new-password" @unless ($user) required @endunless>
                <button type="button" class="btn btn-outline-secondary"
                        data-toggle-password="#password">Lihat</button>
            </div>
            <div class="form-text">
                @if ($user)
                    Kosongkan jika tidak ingin mengganti password.
                @endif
                Minimal 8 karakter, huruf besar, huruf kecil, angka, dan simbol.
            </div>
            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="password_confirmation" class="form-label fw-semibold">Ulangi Password</label>
            <div class="input-group">
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="form-control" autocomplete="new-password">
                <button type="button" class="btn btn-outline-secondary"
                        data-toggle-password="#password_confirmation">Lihat</button>
            </div>
        </div>
    </div>
</div>

@include('partials.password-toggle')
