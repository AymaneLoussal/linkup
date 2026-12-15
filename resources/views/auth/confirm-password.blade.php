<x-guest-layout heading="Confirm your password" intro="This is a protected area. Enter your password to continue.">
    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf
        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="mt-1.5" type="password" name="password" required autofocus autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <x-primary-button class="w-full">Confirm</x-primary-button>
    </form>
</x-guest-layout>
