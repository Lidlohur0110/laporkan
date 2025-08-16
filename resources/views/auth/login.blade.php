<x-guest-layout>
    <head>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" defer></script>
    </head>
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="sm:mx-auto sm:w-full sm:max-w-md bg-white bg-opacity-75 p-6 rounded-2xl shadow-xl">
            <div class="flex flex-col items-center">
                <img class="h-24 w-24 mb-4 rounded-full object-cover shadow-md ring-4 ring-indigo-300" src="{{ asset('image/kecamatan.jpg') }}" alt="Your Company">
                <h2 class="text-center text-3xl font-bold text-gray-900">Login</h2>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4" novalidate>
                @csrf

                <!-- Email Address -->
                <div>
                    <div class="relative mt-1">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="fa-solid fa-envelope text-gray-500"></i>
                        </span>
                        <x-text-input id="email" placeholder="Email" class="block pl-10 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <div class="relative mt-1">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="fa-solid fa-lock text-gray-500"></i>
                        </span>
                        <x-text-input id="password" placeholder="Password" class="block pl-10 pr-10 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="password" name="password" required autocomplete="current-password" />
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer" id="toggle-password">
                            <i class="fa-solid fa-eye text-gray-500" id="password-icon"></i>
                        </span>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <script>
                    document.getElementById('toggle-password').addEventListener('click', function () {
                        const passwordInput = document.getElementById('password');
                        const icon = document.getElementById('password-icon');
                        if (passwordInput.type === 'password') {
                            passwordInput.type = 'text';
                            icon.classList.remove('fa-eye');
                            icon.classList.add('fa-eye-slash');
                        } else {
                            passwordInput.type = 'password';
                            icon.classList.remove('fa-eye-slash');
                            icon.classList.add('fa-eye');
                        }
                    });
                </script>

                <!-- Remember Me & Forgot Password -->
                <div class="flex justify-between items-center">
                    <label class="flex items-center space-x-2">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                        <span class="text-sm text-gray-600">{{ __('Ingatkan Saya') }}</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:text-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ __('Lupa Password?') }}</a>
                    @endif
                </div>

                <!-- Submit Button -->
                <div>
                    <x-primary-button class="w-full flex items-center justify-center py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 text-white text-lg font-semibold">{{ __('Masuk') }}</x-primary-button>
                </div>

                {{-- <!-- Registration Link -->
                <p class="mt-4 text-center text-sm text-gray-500">
                    Belum Terdaftar?
                    <a href="{{ url('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-500">Registrasi</a>
                </p> --}}
            </form>
        </div>
    </div>

    <!-- Background Image -->
    <div class="absolute inset-0 w-full h-full bg-cover bg-center -z-10" style="background-image: url('{{ asset('image/bglogin.jpg') }}');"></div>
    {{-- @include('components.notifikasi-login-logout') --}}

</x-guest-layout>
