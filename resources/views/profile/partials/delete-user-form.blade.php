<section class="space-y-6">
    <header>
        <h2 class="text-xl font-bold">
            Delete account
        </h2>

        <p class="mt-1 text-ink-soft">
            This permanently removes your profile, posts, comments and friendships. It can't be undone.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Delete account</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-xl font-bold">
                Delete your linkUp account?
            </h2>

            <p class="mt-1 text-ink-soft">
                Your profile, posts, comments and friendships will be gone for good. Enter your password to confirm.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="Password" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1.5"
                    placeholder="Password"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Keep my account
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    Delete account
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
