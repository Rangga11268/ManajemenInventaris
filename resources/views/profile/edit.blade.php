<x-app-layout>
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-16">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900">{{ __('Profile') }}</h2>
        </div>

        <div class="grid gap-6 mb-8">
            <div class="dashboard-card">
                <div class="max-w-3xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
            
            <div class="dashboard-card">
                <div class="max-w-3xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
            
            <div class="dashboard-card border-2 border-red-200">
                <div class="max-w-3xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
