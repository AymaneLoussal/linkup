<section>
    <header>
        <h2 class="text-xl font-bold">Profile</h2>
        <p class="mt-1 text-ink-soft">This is what friends see when they find you.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div class="flex items-center gap-5">
            <x-avatar :user="$user" size="lg" />
            <div class="flex-1">
                <x-input-label for="profile_photo" value="Profile photo" />
                <input type="file" name="profile_photo" id="profile_photo" accept="image/png,image/jpeg"
                       class="mt-1.5 block w-full text-sm text-ink-soft file:me-4 file:rounded-full file:border-0 file:bg-cobalt-50 file:px-4 file:py-2 file:font-bold file:text-cobalt-700 hover:file:bg-cobalt-100">
                <p class="mt-1 text-sm text-ink-soft">JPG or PNG, up to 2 MB.</p>
                <x-input-error :messages="$errors->get('profile_photo')" class="mt-2" />
            </div>
        </div>

        <div>
            <x-input-label for="name" value="Full name" />
            <x-text-input id="name" name="name" type="text" class="mt-1.5" :value="old('name', $user->name)" required autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="username" value="Username" />
            <div class="relative mt-1.5">
                <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-ink-faint" aria-hidden="true">@</span>
                <x-text-input id="username" class="ps-9" type="text" name="username" :value="old('username', $user->username)" required maxlength="30" />
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('username')" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" class="mt-1.5" :value="old('email', $user->email)" required autocomplete="email" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p class="mt-2 text-sm text-ink-soft">
                    Your email address isn't verified yet.
                    <button form="send-verification" class="link">Resend the verification email</button>
                </p>
                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 text-sm font-bold text-emerald-700">A new verification link is on its way.</p>
                @endif
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>Save profile</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
                   role="status" class="text-sm font-bold text-emerald-700">Saved.</p>
            @endif
        </div>
    </form>
</section>
