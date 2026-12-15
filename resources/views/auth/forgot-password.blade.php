<x-guest-layout heading="Reset your password" intro="Enter the email you signed up with and we'll send you a link to choose a new password.">
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1.5" type="email" name="email" :value="old('email')" required autofocus autocomplete="email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <x-primary-button class="w-full">Send reset link</x-primary-button>
    </form>

    <p class="mt-8 text-center text-sm text-ink-soft">Remembered it? <a href="{{ route('login') }}" class="link">Back to log in</a></p>
</x-guest-layout>
