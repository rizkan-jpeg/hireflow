@props(['name', 'size' => 'size-9'])
@php
    $palette = ['#1f4d3b', '#8a5a2b', '#3b5b7a', '#7a3b4f', '#4f6b2e', '#5a4a7a'];
    $bg = $palette[crc32($name) % count($palette)];
    $initials = Str::of($name)->explode(' ')->take(2)->map(fn ($w) => Str::upper(Str::substr($w, 0, 1)))->join('');
@endphp
<span {{ $attributes->class([$size, 'grid shrink-0 place-items-center rounded-full text-[11px] font-semibold text-white']) }} style="background: {{ $bg }}">{{ $initials }}</span>
