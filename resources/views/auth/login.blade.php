<x-guest-layout heading="Welcome back" intro="Log in to see what your friends are sharing.">
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1.5" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex items-baseline justify-between">
                <x-input-label for="password" value="Password" />
                @if (Route::has('password.request'))
                    <a class="text-sm link" href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>
            <x-text-input id="password" class="mt-1.5" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="flex items-center gap-2">
            <input id="remember_me" type="checkbox" class="rounded border-line text-cobalt-500 focus:ring-cobalt-500" name="remember">
            <span class="text-sm text-ink-soft">Keep me logged in</span>
        </label>

        <x-primary-button class="w-full">Log in</x-primary-button>
    </form>

    <p class="mt-8 text-center text-sm text-ink-soft">New to linkUp? <a href="{{ route('register') }}" class="link">Create an account</a></p>
</x-guest-layout>
