<x-app-layout :title="$user->name">
    <div class="mx-auto max-w-2xl">
        <section class="card mb-8 overflow-hidden">
            <div class="h-24 bg-ink" aria-hidden="true">
                <svg class="h-full w-full opacity-25" preserveAspectRatio="xMidYMid slice" viewBox="0 0 320 64" fill="none">
                    <rect x="210" y="-6" width="90" height="46" rx="23" stroke="#B7C7FA" stroke-width="3" transform="rotate(-20 255 17)"/>
                    <rect x="250" y="14" width="90" height="46" rx="23" stroke="#FFD27A" stroke-width="3" transform="rotate(-20 295 37)"/>
                </svg>
            </div>
            <div class="flex flex-wrap items-end justify-between gap-4 px-6 pb-6">
                <div class="-mt-12">
                    <x-avatar :user="$user" size="xl" class="ring-4" />
                    <h1 class="mt-3 text-3xl font-extrabold tracking-tight">{{ $user->name }}</h1>
                    @if ($user->username)
                        <p class="text-ink-soft">{{ '@'.$user->username }}</p>
                    @endif
                    <p class="mt-3 text-sm text-ink-soft">
                        <strong class="text-ink">{{ $posts->count() }}</strong> {{ Str::plural('post', $posts->count()) }}
                        <span aria-hidden="true">·</span>
                        <strong class="text-ink">{{ $friendCount }}</strong> {{ Str::plural('friend', $friendCount) }}
                        <span aria-hidden="true">·</span>
                        Joined {{ $user->created_at?->format('F Y') }}
                    </p>
                </div>
                @auth
                    @if (auth()->id() === $user->id)
                        <a href="{{ route('profile.edit') }}" class="btn-secondary">Edit profile</a>
                    @else
                        <x-friend-action :user="$user" :status="$friendStatus" :request="$pendingRequest" />
                    @endif
                @endauth
            </div>
        </section>

        <h2 class="mb-4 text-xl font-bold">Posts</h2>
        <div class="space-y-6">
            @forelse ($posts as $post)
                <x-post-card :post="$post" />
            @empty
                <x-empty-state title="Nothing posted yet">
                    {{ auth()->id() === $user->id ? 'Your posts will show up here.' : $user->name.' hasn’t shared anything yet.' }}
                    @if (auth()->id() === $user->id)
                        <x-slot name="action"><a href="{{ route('feed') }}" class="btn-primary">Write your first post</a></x-slot>
                    @endif
                </x-empty-state>
            @endforelse
        </div>
    </div>
</x-app-layout>
