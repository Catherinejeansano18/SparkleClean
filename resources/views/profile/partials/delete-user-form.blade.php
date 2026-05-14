<section class="space-y-6">
    <header class="mb-6">
        <h2 class="text-lg font-bold text-red-700 dark:text-red-400 flex items-center gap-2">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12 19 6.41z"></path>
            </svg>
            {{ __('Danger Zone: Delete Account') }}
        </h2>

        <div class="mt-3 p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded">
            <p class="text-sm text-red-800 dark:text-red-200 font-semibold">
                ⚠️ {{ __('Warning: This action cannot be undone!') }}
            </p>
            <p class="mt-2 text-sm text-red-700 dark:text-red-300">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. This includes all orders, inventory records, and user information.') }}
            </p>
        </div>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        <svg class="w-4 h-4 mr-2 inline" fill="currentColor" viewBox="0 0 24 24">
            <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12 19 6.41z"></path>
        </svg>
        {{ __('Delete My Account') }}
    </x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-900 flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"></path>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-red-700 dark:text-red-400">
                    {{ __('Delete Account?') }}
                </h2>
            </div>

            <div class="space-y-3 mb-6">
                <p class="text-sm text-gray-700 dark:text-gray-300">
                    {{ __('This action is irreversible. All your data will be permanently deleted.') }}
                </p>
                <div class="bg-red-50 dark:bg-red-900/20 p-3 rounded text-sm text-red-800 dark:text-red-300 space-y-2">
                    <p class="font-semibold">{{ __('What will be deleted:') }}</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li>{{ __('Your account and profile') }}</li>
                        <li>{{ __('All orders and history') }}</li>
                        <li>{{ __('All associated records') }}</li>
                    </ul>
                </div>
            </div>

            <div class="mt-6">
                <x-input-label for="password" :value="__('Enter your password to confirm')" />
                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-2 block w-full"
                    placeholder="••••••••"
                    required
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button>
                    <svg class="w-4 h-4 mr-2 inline" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12 19 6.41z"></path>
                    </svg>
                    {{ __('Yes, Delete My Account') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
