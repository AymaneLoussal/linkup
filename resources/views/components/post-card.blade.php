@props(['post', 'showComments' => true])
@php
    $me = auth()->user();
    $liked = $me && $post->likes->contains('user_id', $me->id);
    $likeCount = $post->likes->count();
    $comments = $post->relationLoaded('comments') ? $post->comments : collect();
    $author = $post->user;
@endphp
<article {{ $attributes->merge(['class' => 'card overflow-hidden']) }} aria-labelledby="post-{{ $post->id }}-author">
    <header class="flex items-center gap-3 px-5 pt-5">
        <a href="{{ route('profile.show', $author) }}" tabindex="-1" aria-hidden="true"><x-avatar :user="$author" /></a>
        <div class="min-w-0 flex-1">
            <a id="post-{{ $post->id }}-author" href="{{ route('profile.show', $author) }}" class="block truncate font-bold hover:underline">{{ $author->name }}</a>
            <p class="truncate text-sm text-ink-soft">
                @if ($author->username){{ '@'.$author->username }} · @endif<time datetime="{{ $post->created_at->toIso8601String() }}" title="{{ $post->created_at->format('M j, Y g:i A') }}">{{ $post->created_at->diffForHumans() }}</time>
            </p>
        </div>

        @if ($me && ($me->can('update', $post) || $me->can('delete', $post)))
            <x-dropdown align="right" width="w-40">
                <x-slot name="trigger">
                    <button type="button" class="rounded-full p-2 text-ink-soft hover:bg-paper hover:text-ink" aria-label="Post options">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><circle cx="4" cy="10" r="1.6"/><circle cx="10" cy="10" r="1.6"/><circle cx="16" cy="10" r="1.6"/></svg>
                    </button>
                </x-slot>
                <x-slot name="content">
                    @can('update', $post)
                        <x-dropdown-link :href="route('posts.edit', $post)">Edit post</x-dropdown-link>
                    @endcan
                    @can('delete', $post)
                        <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post? This can’t be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="block w-full rounded-lg px-3 py-2 text-start text-sm font-bold text-red-700 hover:bg-red-50">Delete post</button>
                        </form>
                    @endcan
                </x-slot>
            </x-dropdown>
        @endif
    </header>

    <div class="px-5 pt-3 text-[1.0625rem] leading-relaxed whitespace-pre-line break-words">{{ $post->content }}</div>

    @if ($post->image)
        <img src="{{ Storage::disk(config('filesystems.uploads'))->url($post->image) }}"
             alt="Photo shared by {{ $author->name }}"
             loading="lazy"
             class="mt-4 max-h-[32rem] w-full border-y border-line bg-paper object-cover">
    @endif

    <footer class="flex items-center gap-2 px-3 py-3">
        @auth
            <form method="POST" action="{{ route('posts.like', $post) }}">
                @csrf
                <button type="submit" aria-pressed="{{ $liked ? 'true' : 'false' }}"
                        class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-sm font-bold transition-colors {{ $liked ? 'bg-marigold-100 text-marigold-700' : 'text-ink-soft hover:bg-paper hover:text-ink' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="{{ $liked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linejoin="round" d="M12 20.5s-7.5-4.6-7.5-10.2A4.3 4.3 0 0112 7.6a4.3 4.3 0 017.5 2.7c0 5.6-7.5 10.2-7.5 10.2z"/></svg>
                    <span>{{ $liked ? 'Liked' : 'Like' }}</span>
                    <span class="tabular-nums">{{ $likeCount }}</span>
                </button>
            </form>
        @else
            <span class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-bold text-ink-soft">{{ $likeCount }} {{ Str::plural('like', $likeCount) }}</span>
        @endauth
        <span class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-bold text-ink-soft">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linejoin="round" d="M4 5.5h16v10H9l-5 4v-14z"/></svg>
            {{ $comments->count() }} {{ Str::plural('comment', $comments->count()) }}
        </span>
    </footer>

    @if ($showComments && ($comments->isNotEmpty() || $me))
        <section class="border-t border-line bg-paper/60 px-5 py-4" aria-label="Comments">
            @if ($comments->isNotEmpty())
                <ul class="space-y-3">
                    @foreach ($comments->sortBy('created_at') as $comment)
                        <li class="flex gap-3">
                            <a href="{{ route('profile.show', $comment->user) }}" tabindex="-1" aria-hidden="true"><x-avatar :user="$comment->user" size="xs" /></a>
                            <div class="min-w-0 flex-1 rounded-2xl bg-white px-3.5 py-2 border border-line">
                                <div class="flex items-baseline justify-between gap-2">
                                    <a href="{{ route('profile.show', $comment->user) }}" class="truncate text-sm font-bold hover:underline">{{ $comment->user->name }}</a>
                                    <span class="shrink-0 text-xs text-ink-soft">{{ $comment->created_at->diffForHumans(short: true) }}</span>
                                </div>
                                <p class="text-sm leading-relaxed whitespace-pre-line break-words">{{ $comment->content }}</p>
                                @if ($me && $comment->user_id === $me->id)
                                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" class="mt-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-ink-soft hover:text-red-700">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            @auth
                <form method="POST" action="{{ route('comments.store', $post) }}" class="flex items-center gap-2 {{ $comments->isNotEmpty() ? 'mt-4' : '' }}">
                    @csrf
                    <x-avatar :user="$me" size="xs" />
                    <label for="comment-{{ $post->id }}" class="sr-only">Write a comment</label>
                    <input id="comment-{{ $post->id }}" name="content" required maxlength="500" placeholder="Write a comment…"
                           class="field rounded-full py-2 text-sm">
                    <button type="submit" class="btn-primary btn-sm shrink-0">Reply</button>
                </form>
            @endauth
        </section>
    @endif
</article>
