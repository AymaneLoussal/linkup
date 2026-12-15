@php
    $me = Auth::user();
    $pendingCount = $me ? $me->receivedRequests()->where('status', 'pending')->count() : 0;
    $links = $me ? [
        ['route' => 'feed', 'label' => 'Home'],
        ['route' => 'posts.index', 'label' => 'Discover'],
        ['route' => 'dashboard', 'label' => 'Find friends', 'also' => 'users.search'],
        ['route' => 'friends.requests', 'label' => 'Requests', 'badge' => $pendingCount],
    ] : [];
@endphp
<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-line bg-paper/90 backdrop-blur" aria-label="Main">
    <div class="mx-auto flex h-16 max-w-5xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <x-wordmark :href="$me ? route('feed') : url('/')" />

        @auth
            <div class="hidden items-center gap-1 md:flex">
                @foreach ($links as $link)
                    <x-nav-link :href="route($link['route'])" :active="request()->routeIs($link['route'], $link['also'] ?? '__none')">
                        {{ $link['label'] }}
                        @if (! empty($link['badge']))
                            <span class="rounded-full bg-marigold-400 px-2 py-0.5 text-xs font-bold text-ink">{{ $link['badge'] }}<span class="sr-only"> pending</span></span>
                        @endif
                    </x-nav-link>
                @endforeach
            </div>

            <div class="hidden md:block">
                <x-dropdown align="right" width="w-56">
                    <x-slot name="trigger">
                        <button type="button" class="flex items-center gap-2 rounded-full p-1 pe-3 hover:bg-white" aria-label="Account menu for {{ $me->username ?: $me->name }}">
                            <x-avatar :user="$me" size="sm" />
                            <svg class="h-4 w-4 text-ink-soft" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-3 py-2">
                            <p class="font-bold">{{ $me->name }}</p>
                            @if ($me->username)<p class="text-sm text-ink-soft">{{ '@'.$me->username }}</p>@endif
                        </div>
                        <x-dropdown-link :href="route('profile.show', $me)">Your profile</x-dropdown-link>
                        <x-dropdown-link :href="route('profile.edit')">Settings</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full rounded-lg px-3 py-2 text-start text-sm font-bold text-ink-soft hover:bg-paper hover:text-ink">Log out</button>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <button type="button" @click="open = ! open" class="rounded-full p-2 text-ink hover:bg-white md:hidden"
                    :aria-expanded="open.toString()" aria-controls="mobile-menu" aria-label="Menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path x-show="! open" stroke-linecap="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/>
                    <path x-show="open" x-cloak stroke-linecap="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        @else
            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}" class="btn btn-sm text-ink hover:bg-white">Log in</a>
                <a href="{{ route('register') }}" class="btn-primary btn-sm">Create account</a>
            </div>
        @endauth
    </div>

    @auth
        <div id="mobile-menu" x-show="open" x-cloak @click.outside="open = false" class="border-t border-line bg-white px-4 pb-4 pt-2 md:hidden">
            <div class="space-y-1">
                @foreach ($links as $link)
                    <x-responsive-nav-link :href="route($link['route'])" :active="request()->routeIs($link['route'], $link['also'] ?? '__none')">
                        {{ $link['label'] }}
                        @if (! empty($link['badge']))
                            <span class="rounded-full bg-marigold-400 px-2 py-0.5 text-xs font-bold text-ink">{{ $link['badge'] }}<span class="sr-only"> pending</span></span>
                        @endif
                    </x-responsive-nav-link>
                @endforeach
            </div>
            <div class="mt-3 flex items-center gap-3 border-t border-line px-4 pt-4">
                <x-avatar :user="$me" size="sm" />
                <div>
                    <p class="font-bold">{{ $me->name }}</p>
                    <p class="text-sm text-ink-soft">{{ $me->email }}</p>
                </div>
            </div>
            <div class="mt-2 space-y-1">
                <x-responsive-nav-link :href="route('profile.show', $me)">Your profile</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('profile.edit')">Settings</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full rounded-xl px-4 py-3 text-base font-bold text-ink-soft hover:bg-paper hover:text-ink">Log out</button>
                </form>
            </div>
        </div>
    @endauth
</nav>
