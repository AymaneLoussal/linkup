@php $me = auth()->user(); @endphp
<form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data"
      x-data="{ count: {{ mb_strlen(old('content', '')) }}, file: '' }"
      {{ $attributes->merge(['class' => 'card p-5']) }}>
    @csrf
    <div class="flex gap-3">
        <x-avatar :user="$me" />
        <div class="flex-1">
            <label for="new-post" class="sr-only">Write a post</label>
            <textarea id="new-post" name="content" rows="3" maxlength="1000" required
                      placeholder="What's new, {{ Str::before($me->name, ' ') }}?"
                      @input="count = $event.target.value.length"
                      class="field resize-y border-0 bg-paper text-[1.0625rem] focus:bg-white">{{ old('content') }}</textarea>
            <x-input-error :messages="$errors->get('content')" class="mt-2" />
            <x-input-error :messages="$errors->get('image')" class="mt-2" />
        </div>
    </div>
    <div class="mt-3 flex flex-wrap items-center justify-between gap-3 ps-14">
        <label class="inline-flex cursor-pointer items-center gap-2 rounded-full px-3 py-1.5 text-sm font-bold text-cobalt-600 hover:bg-cobalt-50 focus-within:ring-2 focus-within:ring-cobalt-500">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><circle cx="9" cy="10" r="1.8"/><path d="M21 16l-5-5-8 8"/></svg>
            <span x-text="file || 'Add a photo'">Add a photo</span>
            <input type="file" name="image" accept="image/*" class="sr-only" @change="file = $event.target.files[0]?.name || ''">
        </label>
        <div class="flex items-center gap-3">
            <span class="text-sm tabular-nums text-ink-soft" :class="count > 900 && 'text-marigold-700 font-bold'" x-text="`${count}/1000`" aria-live="polite"></span>
            <x-primary-button>Post</x-primary-button>
        </div>
    </div>
</form>
