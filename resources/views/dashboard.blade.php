<x-app-layout title="Find friends">
    <div class="mx-auto max-w-2xl">
        <x-page-header title="Find friends">Search by username. Once they accept, their posts show up in your Home feed.</x-page-header>

        <form action="{{ route('users.search') }}" method="GET" role="search" class="mb-8">
            <label for="q" class="sr-only">Username</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-5 top-1/2 h-5 w-5 -translate-y-1/2 text-ink-faint" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M21 21l-5-5m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input id="q" type="search" name="q" value="{{ $query }}" placeholder="Search usernames" autocomplete="off" autofocus
                       class="field rounded-full py-3.5 ps-14 pe-32 text-lg shadow-lift">
                <button type="submit" class="btn-primary absolute right-1.5 top-1/2 -translate-y-1/2">Search</button>
            </div>
        </form>

        @if ($query === '' || $query === null)
            <x-empty-state title="Who are you looking for?">
                Type part of a username above. Ask your friends for theirs, or share yours: <strong class="text-ink">{{ '@'.auth()->user()->username }}</strong>
            </x-empty-state>
        @elseif ($users->isEmpty())
            <x-empty-state title="No one matches “{{ $query }}”">
                Check the spelling, or try fewer letters.
            </x-empty-state>
        @else
            <p class="mb-3 text-sm text-ink-soft" aria-live="polite">{{ $users->count() }} {{ Str::plural('result', $users->count()) }} for “{{ $query }}”</p>
            <ul class="card divide-y divide-line">
                @foreach ($users as $user)
                    <li class="flex flex-wrap items-center justify-between gap-4 p-4 sm:px-5">
                        <a href="{{ route('profile.show', $user) }}" class="flex min-w-0 items-center gap-3">
                            <x-avatar :user="$user" />
                            <span class="min-w-0">
                                <span class="block truncate font-bold">{{ $user->name }}</span>
                                <span class="block truncate text-sm text-ink-soft">{{ '@'.$user->username }}</span>
                            </span>
                        </a>
                        <x-friend-action :user="$user" :status="$user->friend_status" :request="$user->pending_request" />
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-app-layout>
