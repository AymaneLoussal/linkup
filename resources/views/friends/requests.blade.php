<x-app-layout>
    <x-slot name="header">
        Friend Requests
    </x-slot>

    <div class="p-6 max-w-3xl mx-auto space-y-4">
        @foreach($requests as $req)
            <div class="flex items-center justify-between border p-3 rounded">
                <div class="flex items-center space-x-3">
                    <img
                        class="h-10 w-10 rounded-full"
                        src="{{ $req->sender->profile_photo
                            ? Storage::disk(config('filesystems.uploads'))->url($req->sender->profile_photo)
                            : 'https://ui-avatars.com/api/?name=' . urlencode($req->sender->username)
                        }}"
                    >
                    <span>{{ $req->sender->username }}</span>
                </div>

                <div class="flex space-x-2">
                    <form method="POST" action="{{ route('friends.accept', $req) }}">
                        @csrf
                        <button class="bg-green-500 text-white px-3 py-1 rounded">
                            Accept
                        </button>
                    </form>

                    <form method="POST" action="{{ route('friends.decline', $req) }}">
                        @csrf
                        <button class="bg-red-500 text-white px-3 py-1 rounded">
                            Decline
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
