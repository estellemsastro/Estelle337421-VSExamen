<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-blue-800 leading-tight tracking-wide">
            {{ __('Profiel') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Update Profile Info -->
            <div class="p-6 sm:p-8 bg-gradient-to-r from-blue-50 to-blue-100 shadow-lg sm:rounded-2xl border-2 border-transparent hover:border-blue-700 transition-all duration-300">
                <div class="max-w-xl mx-auto">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password -->
            <div class="p-6 sm:p-8 bg-gradient-to-r from-blue-50 to-blue-100 shadow-lg sm:rounded-2xl border-2 border-transparent hover:border-blue-700 transition-all duration-300">
                <div class="max-w-xl mx-auto">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete User -->
            <div class="p-6 sm:p-8 bg-gradient-to-r from-blue-50 to-blue-100 shadow-lg sm:rounded-2xl border-2 border-transparent hover:border-blue-700 transition-all duration-300">
                <div class="max-w-xl mx-auto">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
