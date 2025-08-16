<x-guest-layout>
    <div class="flex items-center justify-center min-h-screen">
        <div class="sm:mx-auto sm:w-full sm:max-w-lg bg-white p-8 rounded-md shadow-lg">
            {{ __('Anda berada di area penting aplikasi. Untuk melanjutkan, silakan konfirmasi kata sandi Anda.') }}


            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" />

                    <x-text-input id="password" class="block mt-1 w-full"
                                    type="password"
                                    name="password"
                                    required autocomplete="current-password" />

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex justify-end mt-4">
                    <x-primary-button>
                        {{ __('Confirm') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
