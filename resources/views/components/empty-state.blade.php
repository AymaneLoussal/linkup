@props(['title'])
<div {{ $attributes->merge(['class' => 'card px-6 py-12 text-center']) }}>
    <x-application-logo class="mx-auto h-10 w-10 opacity-80" />
    <h3 class="mt-4 text-xl font-bold">{{ $title }}</h3>
    <div class="mx-auto mt-2 max-w-sm text-ink-soft">{{ $slot }}</div>
    @isset($action)
        <div class="mt-6">{{ $action }}</div>
    @endisset
</div>
