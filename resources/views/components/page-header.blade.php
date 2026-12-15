@props(['title'])
<div {{ $attributes->merge(['class' => 'mb-8']) }}>
    <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $title }}</h1>
    @if (trim($slot))
        <p class="mt-2 max-w-xl text-ink-soft">{{ $slot }}</p>
    @endif
</div>
