<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Friends Feed
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">

        @forelse($posts as $post)
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-4 mb-4">

                {{-- User info --}}
                <div class="flex items-center mb-2">
                    <img class="h-10 w-10 rounded-full object-cover mr-2"
                         src="{{ $post->user->profile_photo
                            ? Storage::disk(config('filesystems.uploads'))->url($post->user->profile_photo)
                            : 'https://ui-avatars.com/api/?name=' . urlencode($post->user->username)
                         }}">
                    <span class="font-semibold">{{ $post->user->username }}</span>
                    <span class="text-gray-500 ml-2 text-sm">
                        {{ $post->created_at->diffForHumans() }}
                    </span>
                </div>

                {{-- Content --}}
                <p class="mb-2">{{ $post->content }}</p>

                {{-- Image --}}
                @if($post->image)
                    <img src="{{ Storage::disk(config('filesystems.uploads'))->url($post->image) }}"
                         class="max-h-96 w-full object-cover rounded mb-2">
                @endif



            </div>
            <form action="{{ route('posts.like', $post) }}" method="POST" class="inline">
                @csrf

                <button class="flex items-center gap-1 text-sm
        {{ $post->isLikedBy(auth()->user()) ? 'text-red-500' : 'text-gray-500' }}">

                    ❤️ {{ $post->likes->count() }}
                </button>
            </form>

        @empty
            <p class="text-gray-500 text-center">
                No posts from your friends yet.
            </p>
        @endforelse

    </div>
</x-app-layout>
