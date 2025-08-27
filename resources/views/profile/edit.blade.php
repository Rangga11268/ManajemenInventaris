<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 mb-8">
                <div class="p-6 bg-white dark:bg-gray-800 shadow-lg sm:rounded-lg transition-all hover:shadow-xl">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        {{ __('Profile Information') }}
                    </h2>
                    <div class="max-w-3xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
                <div class="p-6 bg-white dark:bg-gray-800 shadow-lg sm:rounded-lg transition-all hover:shadow-xl">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        {{ __('Update Password') }}
                    </h2>
                    <div class="max-w-3xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
                <div
                    class="p-6 bg-white dark:bg-gray-800 shadow-lg sm:rounded-lg transition-all hover:shadow-xl border-2 border-red-200 dark:border-red-800">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        {{ __('Delete Account') }}
                    </h2>
                    <div class="max-w-3xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
