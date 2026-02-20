<x-app-layout>
    <section class="max-w-7xl mx-auto px-6 py-8">
        <div class="page-header">
            <div>
                <h1 class="page-title">{{ __('Profil') }}</h1>
                <p class="text-sm text-gray-500 mt-1">Kelola informasi akun Anda</p>
            </div>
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
