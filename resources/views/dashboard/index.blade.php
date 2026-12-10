@extends('layouts.app')

@section('title', 'Dashboard - KursusKu')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <p class="text-uppercase small text-secondary fw-semibold mb-1">Analytics</p>
        <h1 class="h3 mb-1">Dashboard KursusKu</h1>
        <p class="text-muted mb-0">Semua angka dan grafik dibaca langsung dari database.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        @if (auth()->user()->isAdmin())
            <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-dark">Audit Log</a>
        @endif
        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Kembali ke Beranda</a>
    </div>
</div>

{{-- KPI dasar (menuju halaman terkait) --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <a href="{{ route('courses.index') }}" class="card h-100 shadow-sm text-decoration-none">
            <div class="card-body">
                <div class="text-secondary small">Total Course</div>
                <div class="kpi-value text-dark">{{ $stats['courses'] }}</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('courses.index', ['status' => 'open']) }}" class="card h-100 shadow-sm text-decoration-none">
            <div class="card-body">
                <div class="text-secondary small">Course Open</div>
                <div class="kpi-value text-success">{{ $stats['open_courses'] }}</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('participants.index') }}" class="card h-100 shadow-sm text-decoration-none">
            <div class="card-body">
                <div class="text-secondary small">Participant</div>
                <div class="kpi-value text-dark">{{ $stats['participants'] }}</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('enrollments.index') }}" class="card h-100 shadow-sm text-decoration-none">
            <div class="card-body">
                <div class="text-secondary small">Total Enrollment</div>
                <div class="kpi-value text-dark">{{ $stats['enrollments'] }}</div>
            </div>
        </a>
    </div>
</div>

{{-- KPI tambahan (analitik) --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="text-secondary small">Enrollment Bulan Ini</div>
                <div class="kpi-value" id="kpi-month">{{ $kpis['enrollments_this_month'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="text-secondary small">Course Paling Diminati</div>
                <div class="kpi-value fs-4">{{ $kpis['top_course'] }}</div>
                @if ($kpis['top_course_count'] > 0)
                    <div class="small text-secondary">{{ $kpis['top_course_count'] }} enrollment</div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="text-secondary small">Rata-rata Enrollment / Course</div>
                <div class="kpi-value">{{ number_format($kpis['average_per_course'], 1, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="text-secondary small">Pemakaian Total Kuota</div>
                <div class="kpi-value">{{ number_format($kpis['quota_usage'], 1, ',', '.') }}%</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Grafik 1: perbandingan popularitas antar course --}}
    <div class="col-lg-6">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h2 class="h5 mb-1">Enrollment per Course</h2>
                <p class="text-secondary small">Membandingkan jumlah enrollment pada maksimal delapan course teratas.</p>

                @forelse ($perCourse as $row)
                    <a href="{{ route('courses.show', $row['id']) }}" class="d-block text-decoration-none text-reset mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span>{{ $row['name'] }}</span>
                            <span class="fw-semibold">{{ $row['count'] }}</span>
                        </div>
                        <div class="bar-track" role="img" aria-label="{{ $row['name'] }}: {{ $row['count'] }} enrollment">
                            <div class="bar-fill" style="width: {{ $row['count'] > 0 ? round($row['count'] / $perCourseMax * 100) : 0 }}%;"></div>
                        </div>
                    </a>
                @empty
                    <p class="text-muted mb-0">Belum ada course.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Grafik 2: perkembangan pendaftaran dari waktu ke waktu --}}
    <div class="col-lg-6">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h2 class="h5 mb-1">Trend Enrollment 6 Bulan</h2>
                <p class="text-secondary small">Perkembangan jumlah pendaftaran berdasarkan waktu.</p>

                <svg viewBox="0 0 {{ $chart['width'] }} {{ $chart['height'] }}" class="w-100" role="img"
                     aria-label="Grafik garis trend enrollment 6 bulan terakhir">
                    <line x1="40" y1="{{ $chart['baseline'] }}" x2="{{ $chart['width'] - 40 }}" y2="{{ $chart['baseline'] }}"
                          stroke="#ced4da" stroke-width="1"/>
                    <polyline points="{{ $chart['polyline'] }}" fill="none" stroke="#198754" stroke-width="3"
                              stroke-linejoin="round" stroke-linecap="round"/>
                    @foreach ($chart['points'] as $point)
                        <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="5" fill="#198754"/>
                        <text x="{{ $point['x'] }}" y="{{ $point['y'] - 11 }}" text-anchor="middle"
                              font-size="13" font-weight="700" fill="#212529">{{ $point['count'] }}</text>
                        <text x="{{ $point['x'] }}" y="{{ $chart['baseline'] + 22 }}" text-anchor="middle"
                              font-size="11" fill="#6c757d">{{ $point['label'] }}</text>
                    @endforeach
                </svg>
            </div>
        </div>
    </div>
</div>

{{-- Tabel kapasitas --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h2 class="h5 mb-3">Kapasitas Course</h2>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th class="text-end">Kuota</th>
                        <th class="text-end">Terdaftar</th>
                        <th class="text-end">Sisa</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($capacity as $row)
                        <tr>
                            <td>
                                <a href="{{ route('courses.show', $row['course']) }}" class="d-flex align-items-center gap-2 text-decoration-none text-reset">
                                    @include('partials.course-icon', ['course' => $row['course'], 'size' => 32])
                                    <span>{{ $row['course']->name }}</span>
                                </a>
                            </td>
                            <td class="text-end">{{ $row['course']->quota }}</td>
                            <td class="text-end">{{ $row['registered'] }}</td>
                            <td class="text-end">{{ $row['remaining'] }}</td>
                            <td><span class="badge text-bg-{{ $row['note'][1] }}">{{ $row['note'][0] }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">Belum ada course.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
