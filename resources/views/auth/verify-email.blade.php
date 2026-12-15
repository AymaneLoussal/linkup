<x-guest-layout heading="Check your inbox" intro="We sent a verification link to your email. Open it to finish setting up your account.">
    @if (session('status') == 'verification-link-sent')
        <x-auth-session-status class="mb-6" status="A new verification link is on its way." />
    @endif

    <div class="flex flex-wrap items-center gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>Resend verification email</x-primary-button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="link text-sm">Log out</button>
        </form>
    </div>
</x-guest-layout>
