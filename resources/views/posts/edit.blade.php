<x-app-layout title="Edit post">
    <div class="mx-auto max-w-2xl">
        <x-page-header title="Edit post" />

        <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="card space-y-5 p-6">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="content" value="Post" />
                <textarea id="content" name="content" rows="5" maxlength="1000" required class="field mt-1.5 text-[1.0625rem]">{{ old('content', $post->content) }}</textarea>
                <x-input-error :messages="$errors->get('content')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="image" value="Photo" />
                @if ($post->image)
                    <img src="{{ Storage::disk(config('filesystems.uploads'))->url($post->image) }}" alt="Current photo" class="mt-1.5 h-40 w-full rounded-xl border border-line object-cover">
                    <p class="mt-2 text-sm text-ink-soft">Choose a new file to replace this photo.</p>
                @endif
                <input id="image" type="file" name="image" accept="image/*"
                       class="mt-1.5 block w-full text-sm text-ink-soft file:me-4 file:rounded-full file:border-0 file:bg-cobalt-50 file:px-4 file:py-2 file:font-bold file:text-cobalt-700 hover:file:bg-cobalt-100">
                <x-input-error :messages="$errors->get('image')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ url()->previous() === url()->current() ? route('posts.index') : url()->previous() }}" class="btn-secondary">Cancel</a>
                <x-primary-button>Save changes</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
