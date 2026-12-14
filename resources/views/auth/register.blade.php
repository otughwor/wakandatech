<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" x-data="{ password: '', confirmation: '', get passwordLongEnough() { return this.password.length >= 8; }, get passwordsMatch() { return this.confirmation.length > 0 && this.password === this.confirmation; } }">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password" x-model="password" aria-describedby="password-requirement"
                            required autocomplete="new-password" />

            <div id="password-requirement" class="mt-2 text-sm" role="status" aria-live="polite" x-bind:class="passwordLongEnough ? 'text-green-700' : 'text-red-700'">
                <p class="flex items-center gap-2">
                    <span class="font-semibold" x-text="passwordLongEnough ? 'Met' : 'Not met'"></span>
                    <span>At least 8 characters</span>
                </p>
                <p class="mt-1 text-gray-600" x-show="password.length > 0 && !passwordLongEnough" x-text="`Add ${8 - password.length} more character${8 - password.length === 1 ? '' : 's'}.`"></p>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" x-model="confirmation" aria-describedby="password-match" required autocomplete="new-password" />

            <p id="password-match" class="mt-2 text-sm" role="status" aria-live="polite" x-bind:class="confirmation.length === 0 ? 'text-gray-600' : (passwordsMatch ? 'text-green-700' : 'text-red-700')">
                <span x-text="confirmation.length === 0 ? 'Re-enter your password to confirm it.' : (passwordsMatch ? 'Passwords match.' : 'Passwords do not match.')"></span>
            </p>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
