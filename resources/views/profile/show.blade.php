<x-app-layout>
    <div class="max-w-2xl mx-auto">

        {{-- USER INFO --}}
        <div class="bg-white p-4 rounded shadow mb-6">
            <h2 class="text-xl font-bold">{{ $user->name }}</h2>
            <p class="text-gray-500 text-sm">
                {{ $user->posts->count() }} posts
            </p>
        </div>

        {{-- USER POSTS --}}
        @forelse ($posts as $post)
            <div class="bg-white p-4 rounded shadow mb-4">

                <p class="mb-2">{{ $post->content }}</p>

                @if ($post->image)
                    <img src="{{ Storage::disk(config('filesystems.uploads'))->url($post->image) }}" class="rounded mb-2">
                @endif

                {{-- INTERACTIONS --}}
                <div class="flex gap-4 text-sm text-gray-600">
                    ❤️ {{ $post->likes->count() }}
                    💬 {{ $post->comments->count() }}
                </div>

                {{-- COMMENTS --}}
                <div class="mt-3 space-y-2">
                    @foreach ($post->comments as $comment)
                        <div class="text-sm bg-gray-100 p-2 rounded">
                            <strong>
                                <a href="{{ route('profile.show', $comment->user) }}">
                                    {{ $comment->user->name }}
                                </a>
                            </strong>
                            {{ $comment->content }}
                        </div>
                    @endforeach
                </div>

            </div>
        @empty
            <p class="text-center text-gray-500">
                No posts yet.
            </p>
        @endforelse

    </div>
</x-app-layout>
