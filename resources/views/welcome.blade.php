<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => null])
</head>
<body class="min-h-screen">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-white focus:px-4 focus:py-2 focus:font-bold">Skip to content</a>

    <header class="mx-auto flex h-20 max-w-6xl items-center justify-between px-5 sm:px-8">
        <x-wordmark />
        <nav class="flex items-center gap-2" aria-label="Account">
            @auth
                <a href="{{ route('feed') }}" class="btn-primary btn-sm">Open your feed</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm text-ink hover:bg-white">Log in</a>
                <a href="{{ route('register') }}" class="btn-primary btn-sm">Create account</a>
            @endauth
        </nav>
    </header>

    <main id="main" class="overflow-x-clip">
        {{-- Hero --}}
        <section class="mx-auto grid max-w-6xl items-center gap-14 px-5 pb-20 pt-10 sm:px-8 lg:grid-cols-[1.1fr_1fr] lg:pt-16">
            <div>
                <h1 class="font-display text-[clamp(2.75rem,7vw,5.25rem)] font-extrabold leading-[0.95] tracking-[-0.035em]">
                    A feed of people you actually know.
                </h1>
                <p class="mt-6 max-w-[34rem] text-lg leading-relaxed text-ink-soft sm:text-xl">
                    linkUp is a small social network. Add friends by their username, share posts and photos, and see what they're up to in the order it happened.
                </p>
                <div class="mt-9 flex flex-wrap items-center gap-3">
                    @auth
                        <a href="{{ route('feed') }}" class="btn-primary px-7 py-3.5 text-base">Open your feed</a>
                    @else
                        <a href="{{ route('register') }}" class="btn-primary px-7 py-3.5 text-base">Create your account</a>
                        <a href="{{ route('login') }}" class="btn-secondary px-7 py-3.5 text-base">I already have one</a>
                    @endauth
                </div>
            </div>

            {{-- A small, real-looking slice of the app: a request becoming a friendship, then a post. --}}
            <div class="relative mx-auto w-full max-w-md lg:max-w-none" aria-label="Preview of linkUp" role="img">
                <div class="hero-stage relative mt-10 rounded-[2rem] bg-ink p-5 sm:p-7 lg:mt-0">
                    <svg class="pointer-events-none absolute -right-4 -top-16 h-28 w-28 sm:-right-8 sm:-top-20 sm:h-36 sm:w-36" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <rect class="hero-link hero-link-a" x="2.5" y="10.5" width="17" height="11" rx="5.5" stroke="#2F5BEA" stroke-width="2.4" transform="rotate(-45 11 16)"/>
                        <rect class="hero-link hero-link-b" x="12.5" y="10.5" width="17" height="11" rx="5.5" stroke="#FFB547" stroke-width="2.4" transform="rotate(-45 21 16)"/>
                    </svg>

                    <div class="hero-card relative flex items-center gap-3 rounded-2xl bg-white p-4" style="--d: 0ms">
                        <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-marigold-100 font-display font-bold text-marigold-700">SA</span>
                        <div class="min-w-0 flex-1">
                            <p class="font-bold">Salma Amrani</p>
                            <p class="text-sm text-ink-soft">accepted your request</p>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-sm font-bold text-emerald-800">Friends</span>
                    </div>

                    <div class="hero-card relative mt-4 overflow-hidden rounded-2xl bg-white" style="--d: 160ms">
                        <div class="flex items-center gap-3 p-4 pb-0">
                            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-cobalt-100 font-display font-bold text-cobalt-700">YB</span>
                            <div>
                                <p class="font-bold">Youssef Benali</p>
                                <p class="text-sm text-ink-soft">@youssef · 12m ago</p>
                            </div>
                        </div>
                        <p class="px-4 pt-3 text-[1.0625rem] leading-relaxed">Finally finished the bookshelf. Took three weekends and one very patient neighbour.</p>
                        <div class="mx-4 mt-3 h-32 rounded-xl bg-[linear-gradient(135deg,#DCE4FD_0%,#B7C7FA_45%,#FFD27A_100%)]"></div>
                        <div class="flex items-center gap-2 px-2 py-3 text-sm font-bold">
                            <span class="inline-flex items-center gap-2 rounded-full bg-marigold-100 px-3 py-1.5 text-marigold-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 20.5s-7.5-4.6-7.5-10.2A4.3 4.3 0 0112 7.6a4.3 4.3 0 017.5 2.7c0 5.6-7.5 10.2-7.5 10.2z"/></svg>
                                Liked 8
                            </span>
                            <span class="px-3 text-ink-soft">2 comments</span>
                        </div>
                        <div class="flex gap-3 border-t border-line bg-paper/60 px-4 py-3">
                            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-marigold-100 text-xs font-bold text-marigold-700">SA</span>
                            <p class="rounded-2xl border border-line bg-white px-3 py-1.5 text-sm"><strong>Salma</strong> It looks great. Bringing books over Saturday.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- How it works: an actual sequence, so it's numbered. --}}
        <section class="border-y border-line bg-white" aria-labelledby="how">
            <div class="mx-auto max-w-6xl px-5 py-20 sm:px-8">
                <h2 id="how" class="max-w-xl text-3xl font-extrabold tracking-tight sm:text-4xl">Up and running in three steps</h2>
                <ol class="mt-12 grid gap-10 md:grid-cols-3">
                    <li>
                        <span class="font-display text-5xl font-extrabold text-cobalt-500" aria-hidden="true">1</span>
                        <h3 class="mt-3 text-xl font-bold">Pick a username</h3>
                        <p class="mt-2 leading-relaxed text-ink-soft">It's how people find you. Add a photo so friends know it's really you.</p>
                    </li>
                    <li>
                        <span class="font-display text-5xl font-extrabold text-cobalt-500" aria-hidden="true">2</span>
                        <h3 class="mt-3 text-xl font-bold">Add your friends</h3>
                        <p class="mt-2 leading-relaxed text-ink-soft">Search their username and send a request. Once they accept, you're connected.</p>
                    </li>
                    <li>
                        <span class="font-display text-5xl font-extrabold text-cobalt-500" aria-hidden="true">3</span>
                        <h3 class="mt-3 text-xl font-bold">Share and reply</h3>
                        <p class="mt-2 leading-relaxed text-ink-soft">Post a thought or a photo. Like and comment on what your friends share.</p>
                    </li>
                </ol>
            </div>
        </section>

        {{-- What makes it different --}}
        <section class="mx-auto max-w-6xl px-5 py-20 sm:px-8" aria-labelledby="different">
            <div class="grid gap-12 lg:grid-cols-[1fr_1.3fr]">
                <h2 id="different" class="text-3xl font-extrabold tracking-tight sm:text-4xl">Built to stay small on purpose</h2>
                <dl class="grid gap-8 sm:grid-cols-2">
                    <div class="border-t-4 border-ink pt-4">
                        <dt class="text-lg font-bold">Friends only on Home</dt>
                        <dd class="mt-1 text-ink-soft">Your Home feed shows your posts and your friends' posts. Nobody else.</dd>
                    </div>
                    <div class="border-t-4 border-ink pt-4">
                        <dt class="text-lg font-bold">Newest first, always</dt>
                        <dd class="mt-1 text-ink-soft">No ranking and no "suggested for you". Posts appear in the order they were shared.</dd>
                    </div>
                    <div class="border-t-4 border-ink pt-4">
                        <dt class="text-lg font-bold">You choose who's in</dt>
                        <dd class="mt-1 text-ink-soft">Every friendship starts with a request you can accept or decline.</dd>
                    </div>
                    <div class="border-t-4 border-ink pt-4">
                        <dt class="text-lg font-bold">Your account, your call</dt>
                        <dd class="mt-1 text-ink-soft">Edit or delete any post. Delete your account and everything goes with it.</dd>
                    </div>
                </dl>
            </div>
        </section>

        {{-- Closing call to action --}}
        <section class="px-5 pb-20 sm:px-8">
            <div class="relative mx-auto max-w-6xl overflow-hidden rounded-[2rem] bg-cobalt-500 px-8 py-14 text-white sm:px-14">
                <svg class="pointer-events-none absolute -bottom-16 -right-10 h-72 w-72 opacity-30" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <rect x="2.5" y="10.5" width="17" height="11" rx="5.5" stroke="#fff" stroke-width="1.4" transform="rotate(-45 11 16)"/>
                    <rect x="12.5" y="10.5" width="17" height="11" rx="5.5" stroke="#FFD27A" stroke-width="1.4" transform="rotate(-45 21 16)"/>
                </svg>
                <h2 class="relative max-w-lg text-3xl font-extrabold tracking-tight sm:text-4xl">Your friends are a username away.</h2>
                <div class="relative mt-8 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn bg-white px-7 py-3.5 text-base text-ink hover:bg-marigold-100">Find friends</a>
                    @else
                        <a href="{{ route('register') }}" class="btn bg-white px-7 py-3.5 text-base text-ink hover:bg-marigold-100">Create your account</a>
                        <a href="{{ route('login') }}" class="btn border border-white/60 px-7 py-3.5 text-base text-white hover:bg-white/10">Log in</a>
                    @endauth
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-line">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-5 py-8 text-sm text-ink-soft sm:px-8">
            <x-wordmark class="scale-90 origin-left" />
            <p>&copy; {{ date('Y') }} linkUp</p>
        </div>
    </footer>
</body>
</html>
