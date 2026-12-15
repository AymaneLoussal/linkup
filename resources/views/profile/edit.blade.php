<x-app-layout title="Settings">
    <div class="mx-auto max-w-2xl">
        <x-page-header title="Settings">Manage your profile, password and account.</x-page-header>

        <div class="space-y-6">
            <div class="card p-6 sm:p-8">
                @include('profile.partials.update-profile-information-form')
            </div>
            <div class="card p-6 sm:p-8">
                @include('profile.partials.update-password-form')
            </div>
            <div class="card border-red-200 p-6 sm:p-8">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
