@props(['title' => null, 'heading' => null, 'intro' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => $title ?? $heading])
    </head>
    <body class="min-h-screen">
        <div class="grid min-h-screen lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
            <aside class="relative hidden overflow-hidden bg-ink p-12 text-white lg:flex lg:flex-col lg:justify-between">
                <x-wordmark light />
                <div class="max-w-md">
                    <p class="font-display text-4xl font-extrabold leading-tight tracking-tight">Your people, in one quiet feed.</p>
                    <p class="mt-4 text-lg text-white/75">Add friends by username, share what you're up to, and see only what they post. No strangers, no algorithm.</p>
                </div>
                <p class="text-sm text-white/60">linkUp</p>
                <svg class="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 opacity-20" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <rect x="2.5" y="10.5" width="17" height="11" rx="5.5" stroke="#B7C7FA" stroke-width="1.2" transform="rotate(-45 11 16)"/>
                    <rect x="12.5" y="10.5" width="17" height="11" rx="5.5" stroke="#FFD27A" stroke-width="1.2" transform="rotate(-45 21 16)"/>
                </svg>
            </aside>

            <main class="flex flex-col px-6 py-8 sm:px-12">
                <div class="lg:hidden"><x-wordmark /></div>
                <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-10">
                    @if ($heading)
                        <h1 class="text-3xl font-extrabold tracking-tight">{{ $heading }}</h1>
                    @endif
                    @if ($intro)
                        <p class="mt-2 text-ink-soft">{{ $intro }}</p>
                    @endif
                    <div class="mt-8">
                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
