<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Post
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">
        <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-4 mb-6">
            <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <textarea name="content" class="w-full p-2 border rounded mb-2" required>{{ old('content', $post->content) }}</textarea>

                <input type="file" name="image" class="mb-2">
                @if($post->image)
                    <img src="{{ Storage::disk(config('filesystems.uploads'))->url($post->image) }}" class="h-24 w-24 rounded mb-2">
                @endif

                <button class="bg-blue-500 px-3 py-1 rounded text-white hover:bg-blue-700">Update</button>
            </form>
        </div>
    </div>
</x-app-layout>
