@props(['active' => false])

@php
$classes = $active
    ? 'relative inline-flex items-center gap-2 rounded-full bg-ink px-4 py-2 text-sm font-bold text-white'
    : 'relative inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-bold text-ink-soft hover:bg-white hover:text-ink transition-colors';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} @if($active) aria-current="page" @endif>
    {{ $slot }}
</a>
