<form method="POST" action="{{ route('profile.destroy') }}">
    @csrf
    @method('DELETE')

    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Delete Account</h3>

    <p class="text-sm text-gray-400 mb-4">
        Once your account is deleted, all of its resources and data will be permanently deleted.
    </p>

    <!-- Password -->
    <div class="mb-4">
        <x-input-label for="password" :value="__('Confirm Password')" />
        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" placeholder="Enter your password to delete account" required />
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <x-primary-button class="bg-red-600 hover:bg-red-700">
        {{ __('Delete Account') }}
    </x-primary-button>
</form>
