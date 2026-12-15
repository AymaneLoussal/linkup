<x-app-layout title="Home">
    <div class="mx-auto max-w-2xl">
        <x-page-header title="Home">Posts from you and your friends, newest first.</x-page-header>

        <x-post-composer class="mb-8" />

        <div class="space-y-6">
            @forelse ($posts as $post)
                <x-post-card :post="$post" />
            @empty
                <x-empty-state title="Your feed is quiet">
                    Posts from your friends show up here. Find people you know by their username to get started.
                    <x-slot name="action">
                        <a href="{{ route('dashboard') }}" class="btn-primary">Find friends</a>
                    </x-slot>
                </x-empty-state>
            @endforelse
        </div>
    </div>
</x-app-layout>
