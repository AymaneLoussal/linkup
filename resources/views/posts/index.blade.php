<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Feed
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">
        {{-- Create Post Form --}}
        <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-4 mb-6">
            <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <textarea
                    name="content"
                    placeholder="What's on your mind?"
                    class="w-full p-2 border rounded mb-2"
                    required
                >{{ old('content') }}</textarea>

                <input type="file" name="image" class="mb-2">

                <button class="bg-blue-500 px-3 py-1 rounded text-white hover:bg-blue-700">
                    Post
                </button>
            </form>
        </div>

        {{-- Posts Feed --}}
        @foreach($posts as $post)
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-4 mb-4">
                <div class="flex items-center mb-2">
                    <img class="h-10 w-10 rounded-full object-cover mr-2"
                         src="{{ $post->user->profile_photo ? Storage::disk(config('filesystems.uploads'))->url($post->user->profile_photo) : 'https://ui-avatars.com/api/?name=' . urlencode($post->user->username) }}">
                    <span class="font-semibold">{{ $post->user->username }}</span>
                    <span class="text-gray-500 ml-2 text-sm">{{ $post->created_at->diffForHumans() }}</span>
                </div>
                <div class="mb-2">{{ $post->content }}</div>
                @if($post->image)
                    <img src="{{ Storage::disk(config('filesystems.uploads'))->url($post->image) }}" class="w-full h-64 object-cover rounded mb-2">
                @endif
                @can('update', $post)
                    <a href="{{ route('posts.edit', $post) }}"
                       class="text-blue-500 hover:underline">
                        Edit
                    </a>
                @endcan

                @can('delete', $post)
                    <form action="{{ route('posts.destroy', $post) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-500 hover:underline">
                            Delete
                        </button>
                    </form>
                @endcan

            </div>
        @endforeach

    </div>
</x-app-layout>
