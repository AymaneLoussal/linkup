@props(['href' => url('/'), 'light' => false])
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 rounded-lg']) }}>
    <x-application-logo class="h-8 w-8 shrink-0" />
    <span class="font-display text-2xl font-extrabold tracking-tight {{ $light ? 'text-white' : 'text-ink' }}">link<span class="{{ $light ? 'text-marigold-300' : 'text-cobalt-500' }}">Up</span></span>
</a>
