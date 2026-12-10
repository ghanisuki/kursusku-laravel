{{-- Cover course (gambar), atau gradasi warna dengan nama course jika belum ada. Param: $course, $height (opsional). --}}
@php($height = $height ?? 160)
@php($hue = crc32((string) ($course->code ?: $course->name)) % 360)
@if ($course->cover_url)
    <img src="{{ $course->cover_url }}"
         alt="Cover {{ $course->name }}"
         class="w-100 d-block"
         style="height: {{ $height }}px; object-fit: cover;">
@else
    <div class="d-flex align-items-center justify-content-center text-center text-white fw-bold px-3"
         style="height: {{ $height }}px; background: linear-gradient(135deg, hsl({{ $hue }} 60% 38%), hsl({{ ($hue + 45) % 360 }} 65% 26%));"
         aria-label="Cover default {{ $course->name }}">
        <span style="font-size: 1.4rem; text-shadow: 0 1px 4px rgba(0,0,0,.35);">{{ $course->name }}</span>
    </div>
@endif
