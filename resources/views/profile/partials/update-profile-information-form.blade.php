<form method="POST" action="{{ route('profile.update') }}">
    @csrf
    @method('PATCH')

    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Update Profile Information</h3>

    <!-- Name -->
    <div class="mb-4">
        <x-input-label for="name" :value="__('Name')" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <!-- Email -->
    <div class="mb-4">
        <x-input-label for="email" :value="__('Email')" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <x-primary-button>
        {{ __('Save') }}
    </x-primary-button>

    @if (session('status') === 'profile-updated')
        <p class="text-sm text-green-600 mt-2">Profile updated successfully!</p>
    @endif
</form>
