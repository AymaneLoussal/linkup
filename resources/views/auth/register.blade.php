<x-guest-layout heading="Create your account" intro="It takes a minute. Your username is how friends will find you.">
    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="name" value="Full name" />
            <x-text-input id="name" class="mt-1.5" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="username" value="Username" />
            <div class="relative mt-1.5">
                <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-ink-faint" aria-hidden="true">@</span>
                <x-text-input id="username" class="ps-9" type="text" name="username" :value="old('username')" required maxlength="30" autocomplete="username" aria-describedby="username-hint" />
            </div>
            <p id="username-hint" class="mt-1.5 text-sm text-ink-soft">Letters, numbers, dots, dashes and underscores. No spaces.</p>
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1.5" type="email" name="email" :value="old('email')" required autocomplete="email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="password" value="Password" />
                <x-text-input id="password" class="mt-1.5" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="password_confirmation" value="Confirm password" />
                <x-text-input id="password_confirmation" class="mt-1.5" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <div>
            <x-input-label for="profile_photo">Profile photo <span class="font-normal text-ink-soft">(optional)</span></x-input-label>
            <input type="file" name="profile_photo" id="profile_photo" accept="image/png,image/jpeg"
                   class="mt-1.5 block w-full text-sm text-ink-soft file:me-4 file:rounded-full file:border-0 file:bg-cobalt-50 file:px-4 file:py-2 file:font-bold file:text-cobalt-700 hover:file:bg-cobalt-100">
            <x-input-error :messages="$errors->get('profile_photo')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">Create account</x-primary-button>
    </form>

    <p class="mt-8 text-center text-sm text-ink-soft">Already have an account? <a href="{{ route('login') }}" class="link">Log in</a></p>
</x-guest-layout>
