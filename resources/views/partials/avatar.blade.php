{{-- Foto participant, atau avatar default (lingkaran berisi inisial) jika belum punya foto. --}}
@php($size = $size ?? 40)
@if ($participant->photo_url)
    <img src="{{ $participant->photo_url }}"
         alt="Foto {{ $participant->name }}"
         width="{{ $size }}" height="{{ $size }}"
         class="rounded-circle border"
         style="object-fit: cover;">
@else
    <span class="d-inline-flex align-items-center justify-content-center rounded-circle border bg-success-subtle text-success-emphasis fw-semibold"
          style="width: {{ $size }}px; height: {{ $size }}px; font-size: {{ (int) round($size / 2.6) }}px;"
          title="Belum ada foto (avatar default)"
          aria-label="Avatar default {{ $participant->name }}">{{ $participant->initials }}</span>
@endif
