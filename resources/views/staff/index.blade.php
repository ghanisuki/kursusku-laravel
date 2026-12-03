@extends('layouts.app')

@section('title', 'Akun Staff - KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-1">Akun Staff</h1>
        <p class="text-muted small mb-0">Kelola akun Admin dan Operator. Halaman ini hanya untuk Admin.</p>
    </div>
    <a href="{{ route('staff.create') }}" class="btn btn-success">Tambah Akun</a>
</div>

@if ($errors->has('staff'))
    <div class="alert alert-danger">{{ $errors->first('staff') }}</div>
@endif

<form method="GET" action="{{ route('staff.index') }}" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="search" name="q" value="{{ $search }}" class="form-control"
               placeholder="Cari nama, username, atau email" autocomplete="off">
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered align-middle bg-white">
        <thead class="table-dark">
            <tr>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Login terakhir</th>
                <th class="text-nowrap">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->username ?? '-' }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge {{ $user->role === 'admin' ? 'text-bg-dark' : ($user->role === 'operator' ? 'text-bg-primary' : 'text-bg-secondary') }}">
                            {{ strtoupper($user->role) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $user->status === 'active' ? 'text-bg-success' : 'text-bg-danger' }}">
                            {{ $user->status === 'active' ? 'AKTIF' : 'NONAKTIF' }}
                        </span>
                    </td>
                    <td>{{ $user->last_login_at ? $user->last_login_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') : '-' }}</td>
                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            <a href="{{ route('staff.edit', $user) }}" class="btn btn-sm btn-outline-warning">Edit</a>

                            @if (auth()->id() !== $user->id)
                                <form method="POST" action="{{ route('staff.destroy', $user) }}"
                                      onsubmit="return confirm('Hapus akun ini?')">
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
                    <td colspan="7" class="text-center text-muted py-4">Tidak ada akun yang sesuai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="text-muted small">Total: {{ $users->total() }} akun</div>
    <div>{{ $users->links() }}</div>
</div>
@endsection
