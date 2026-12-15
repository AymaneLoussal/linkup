<x-app-layout title="Discover">
    <div class="mx-auto max-w-2xl">
        <x-page-header title="Discover">Everything people are posting on linkUp, including people you haven't added yet.</x-page-header>

        <x-post-composer class="mb-8" />

        <div class="space-y-6">
            @forelse ($posts as $post)
                <x-post-card :post="$post" />
            @empty
                <x-empty-state title="No posts yet">
                    Be the first to share something. Your post will show up here and in your friends' Home feeds.
                </x-empty-state>
            @endforelse
        </div>
    </div>
</x-app-layout>
