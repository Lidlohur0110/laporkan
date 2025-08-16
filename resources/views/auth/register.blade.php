<x-guest-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

    <div class="flex items-center justify-center min-h-screen">
        <div class="sm:mx-auto sm:w-full sm:max-w-lg bg-white p-8 rounded-md shadow-lg">
            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf

                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Nama')" />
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

                    <div class="relative">
                        <x-text-input id="password" class="block mt-1 w-full pr-10" type="password" name="password" required autocomplete="new-password" />

                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer" id="toggle-password">
                            <i class="fas fa-eye text-gray-500" id="password-icon"></i>
                        </span>
                    </div>

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div class="mt-4">
                    <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />

                    <div class="relative">
                        <x-text-input id="password_confirmation" class="block mt-1 w-full pr-10" type="password" name="password_confirmation" required autocomplete="new-password" />

                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer" id="toggle-password-confirm">
                            <i class="fas fa-eye text-gray-500" id="password-confirm-icon"></i>
                        </span>
                    </div>

                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end mt-4">
                    <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                        {{ __('Sudah Terdaftar ?') }}
                    </a>

                    <x-primary-button class="ms-4">
                        {{ __('Registrasi') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
    {{-- js mata --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Untuk password
            const togglePassword = document.getElementById('toggle-password');
            const inputPassword = document.getElementById('password');
            const iconPassword = document.getElementById('password-icon');

            togglePassword.addEventListener('click', function () {
                const isPassword = inputPassword.type === 'password';
                inputPassword.type = isPassword ? 'text' : 'password';
                iconPassword.classList.toggle('fa-eye', !isPassword);
                iconPassword.classList.toggle('fa-eye-slash', isPassword);
            });

            // Untuk konfirmasi password
            const toggleConfirm = document.getElementById('toggle-password-confirm');
            const inputConfirm = document.getElementById('password_confirmation');
            const iconConfirm = document.getElementById('password-confirm-icon');

            toggleConfirm.addEventListener('click', function () {
                const isPassword = inputConfirm.type === 'password';
                inputConfirm.type = isPassword ? 'text' : 'password';
                iconConfirm.classList.toggle('fa-eye', !isPassword);
                iconConfirm.classList.toggle('fa-eye-slash', isPassword);
            });
        });
    </script>

</x-guest-layout>
