{{-- Style komponen UAS 16 (inline supaya tidak perlu build ulang Vite). --}}
<style>
    .course-card { transition: transform .15s ease, box-shadow .15s ease; }
    .course-card:hover { transform: translateY(-3px); box-shadow: 0 .6rem 1.2rem rgba(0,0,0,.12) !important; }
    .course-card .cover-wrap { overflow: hidden; border-radius: var(--bs-card-inner-border-radius) var(--bs-card-inner-border-radius) 0 0; }
    .bar-track { background: #e9ecef; border-radius: 999px; height: 10px; overflow: hidden; }
    .bar-fill { background: #198754; height: 100%; border-radius: 999px; min-width: 4px; }
    .kpi-value { font-size: 1.75rem; font-weight: 800; line-height: 1.2; }
    .breadcrumb { --bs-breadcrumb-divider-color: #8a93a2; font-size: .9rem; }
    .log-badge { min-width: 70px; }
</style>
