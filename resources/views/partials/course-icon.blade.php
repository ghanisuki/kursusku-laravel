{{-- Icon course (gambar), atau lingkaran berisi inisial jika belum ada. Param: $course, $size (opsional). --}}
@php($size = $size ?? 44)
@php($hue = crc32((string) ($course->code ?: $course->name)) % 360)
@if ($course->icon_url)
    <img src="{{ $course->icon_url }}"
         alt="Icon {{ $course->name }}"
         width="{{ $size }}" height="{{ $size }}"
         class="rounded-circle border flex-shrink-0"
         style="object-fit: cover;">
@else
    <span class="d-inline-flex align-items-center justify-content-center rounded-circle border flex-shrink-0 fw-semibold"
          style="width: {{ $size }}px; height: {{ $size }}px; font-size: {{ (int) round($size / 2.6) }}px; background: hsl({{ $hue }} 55% 92%); color: hsl({{ $hue }} 55% 26%);"
          title="Belum ada icon (default)"
          aria-label="Icon default {{ $course->name }}">{{ $course->initials }}</span>
@endif
