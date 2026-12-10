@extends('layouts.app')

@section('title', 'Audit Log - KursusKu')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <p class="text-uppercase small text-secondary fw-semibold mb-1">Security &amp; Traceability</p>
        <h1 class="h3 mb-1">Audit Log Aktivitas Staff</h1>
        <p class="text-muted mb-0">Mencatat siapa melakukan aktivitas, terhadap modul apa, dan kapan.</p>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Kembali ke Dashboard</a>
</div>

<form method="GET" action="{{ route('activity-logs.index') }}" class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label for="action" class="form-label">Action</label>
                <select id="action" name="action" class="form-select">
                    <option value="">Semua Action</option>
                    @foreach ($actions as $value => $label)
                        <option value="{{ $value }}" @selected($filters['action'] === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="module" class="form-label">Module</label>
                <select id="module" name="module" class="form-select">
                    <option value="">Semua Module</option>
                    @foreach ($modules as $module)
                        <option value="{{ $module }}" @selected($filters['module'] === $module)>{{ $module }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="user" class="form-label">User</label>
                <select id="user" name="user" class="form-select">
                    <option value="">Semua Staff</option>
                    @foreach ($staff as $person)
                        <option value="{{ $person->id }}" @selected($filters['user'] === (string) $person->id)>
                            {{ $person->name }} ({{ ucfirst($person->role) }})
                        </option>
                    @endforeach
                    <option value="visitor" @selected($filters['user'] === 'visitor')>Visitor (pendaftaran publik)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="date" class="form-label">Tanggal</label>
                <input type="date" id="date" name="date" value="{{ $filters['date'] }}" class="form-control">
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-3">
            <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-secondary">Reset</a>
            <button type="submit" class="btn btn-dark">Filter Log</button>
        </div>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered align-middle bg-white">
        <thead class="table-dark">
            <tr>
                <th>Waktu</th>
                <th>User</th>
                <th>Action</th>
                <th>Module</th>
                <th>Record</th>
                <th>Deskripsi</th>
                <th>IP</th>
            </tr>
        </thead>
        <tbody>
            @php($badges = ['create' => 'success', 'update' => 'primary', 'delete' => 'danger'])
            @forelse ($logs as $log)
                <tr>
                    <td class="text-nowrap">{{ $log->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }}</td>
                    <td>
                        <div class="fw-semibold">{{ $log->user_name }}</div>
                        <div class="small text-muted">{{ ucfirst($log->user_role ?? '-') }}</div>
                    </td>
                    <td><span class="badge log-badge text-bg-{{ $badges[$log->action] ?? 'secondary' }}">{{ strtoupper($log->action) }}</span></td>
                    <td>{{ $log->module }}</td>
                    <td>{{ $log->record_id ?? '-' }}</td>
                    <td>{{ $log->description }}</td>
                    <td class="text-nowrap">{{ $log->ip_address ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Tidak ada aktivitas yang sesuai filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="text-muted small">
        @if ($logs->total() > 0)
            Menampilkan {{ $logs->firstItem() }}–{{ $logs->lastItem() }} dari {{ $logs->total() }} aktivitas
        @else
            0 aktivitas
        @endif
    </div>
    <div>{{ $logs->links() }}</div>
</div>
@endsection
