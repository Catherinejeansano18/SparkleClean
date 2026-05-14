<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('My Profile') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Account Summary Card -->
            <div class="p-4 sm:p-8 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700 shadow sm:rounded-lg border-l-4 border-indigo-500">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div>
                        <p class="text-sm font-semibold text-gray-600 dark:text-gray-300">Name</p>
                        <p class="text-lg text-gray-900 dark:text-white font-bold">{{ $user->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-600 dark:text-gray-300">Email</p>
                        <p class="text-lg text-gray-900 dark:text-white font-bold">{{ $user->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-600 dark:text-gray-300">Role</p>
                        <p class="text-lg text-gray-900 dark:text-white font-bold">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200">
                                {{ ucfirst($user->role) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-600 dark:text-gray-300">Member Since</p>
                        <p class="text-lg text-gray-900 dark:text-white font-bold">{{ $user->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Update Profile Information -->
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password -->
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="p-4 sm:p-8 bg-red-50 dark:bg-red-900/20 shadow sm:rounded-lg border-l-4 border-red-500">
                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
