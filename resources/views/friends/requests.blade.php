<x-app-layout title="Friend requests">
    <div class="mx-auto max-w-2xl">
        <x-page-header title="Friend requests">People who want to connect with you. Accepting adds their posts to your Home feed.</x-page-header>

        @if ($requests->isEmpty())
            <x-empty-state title="No requests right now">
                When someone adds you, their request will wait for you here.
                <x-slot name="action">
                    <a href="{{ route('dashboard') }}" class="btn-secondary">Find friends</a>
                </x-slot>
            </x-empty-state>
        @else
            <ul class="card divide-y divide-line">
                @foreach ($requests as $req)
                    <li class="flex flex-wrap items-center justify-between gap-4 p-4 sm:px-5">
                        <a href="{{ route('profile.show', $req->sender) }}" class="flex min-w-0 items-center gap-3">
                            <x-avatar :user="$req->sender" />
                            <span class="min-w-0">
                                <span class="block truncate font-bold">{{ $req->sender->name }}</span>
                                <span class="block truncate text-sm text-ink-soft">{{ '@'.$req->sender->username }} · sent {{ $req->created_at->diffForHumans() }}</span>
                            </span>
                        </a>
                        <div class="flex gap-2">
                            <form method="POST" action="{{ route('friends.accept', $req) }}">
                                @csrf
                                <button type="submit" class="btn-primary btn-sm">Accept</button>
                            </form>
                            <form method="POST" action="{{ route('friends.decline', $req) }}">
                                @csrf
                                <button type="submit" class="btn-secondary btn-sm">Decline</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-app-layout>
