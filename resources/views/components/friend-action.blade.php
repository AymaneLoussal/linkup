@props(['user', 'status', 'request' => null])
@switch($status)
    @case('friends')
        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-sm font-bold text-emerald-800">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L8 12.6l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
            Friends
        </span>
        @break
    @case('sent')
        <span class="inline-flex rounded-full bg-marigold-100 px-3 py-1.5 text-sm font-bold text-marigold-700">Request sent</span>
        @break
    @case('received')
        <div class="flex gap-2">
            <form method="POST" action="{{ route('friends.accept', $request) }}">
                @csrf
                <button type="submit" class="btn-primary btn-sm">Accept</button>
            </form>
            <form method="POST" action="{{ route('friends.decline', $request) }}">
                @csrf
                <button type="submit" class="btn-secondary btn-sm">Decline</button>
            </form>
        </div>
        @break
    @default
        <form method="POST" action="{{ route('friends.send', $user) }}">
            @csrf
            <button type="submit" class="btn-primary btn-sm">Add friend</button>
        </form>
@endswitch
