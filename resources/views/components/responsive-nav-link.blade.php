@props(['active' => false])

@php
$classes = $active
    ? 'flex items-center justify-between w-full rounded-xl bg-ink px-4 py-3 text-base font-bold text-white'
    : 'flex items-center justify-between w-full rounded-xl px-4 py-3 text-base font-bold text-ink-soft hover:bg-paper hover:text-ink';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} @if($active) aria-current="page" @endif>
    {{ $slot }}
</a>
