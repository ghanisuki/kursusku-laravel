{{-- Breadcrumb otomatis: Beranda / bagian / halaman. Setiap halaman terhubung kembali ke Beranda. --}}
@php
    $skip = request()->routeIs('home', 'login', 'register', 'password.*');

    $sections = [
        ['courses.*', 'Course', 'courses.index'],
        ['participants.*', 'Participant', 'participants.index'],
        ['enrollments.*', 'Enrollment', 'enrollments.index'],
        ['staff.*', 'Akun Staff', 'staff.index'],
        ['dashboard', 'Dashboard', 'dashboard'],
        ['activity-logs.*', 'Dashboard', 'dashboard'],
        ['catalog.*', 'Katalog', 'catalog.index'],
    ];

    $trail = [];
    foreach ($sections as [$pattern, $label, $route]) {
        if (request()->routeIs($pattern)) {
            $trail[] = [$label, route($route)];
            break;
        }
    }

    $current = trim(str_replace(' - KursusKu', '', $__env->yieldContent('title')));
    $last = end($trail);
    $showCurrent = $current !== '' && (! $last || $last[0] !== $current);
@endphp
@unless ($skip)
    <nav aria-label="breadcrumb" class="mb-2">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            @foreach ($trail as $i => [$label, $url])
                @if ($i === count($trail) - 1 && ! $showCurrent)
                    <li class="breadcrumb-item active" aria-current="page">{{ $label }}</li>
                @else
                    <li class="breadcrumb-item"><a href="{{ $url }}">{{ $label }}</a></li>
                @endif
            @endforeach
            @if ($showCurrent)
                <li class="breadcrumb-item active" aria-current="page">{{ $current }}</li>
            @endif
        </ol>
    </nav>
@endunless
