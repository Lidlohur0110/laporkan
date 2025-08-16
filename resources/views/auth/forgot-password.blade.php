<x-guest-layout>
    <div class="flex items-center justify-center min-h-screen">
        <div class="sm:mx-auto sm:w-full sm:max-w-lg bg-white p-8 rounded-md shadow-lg">
            <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                {{ __('Lupa kata sandi? Tenang saja! Masukkan alamat email Anda, dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi dengan cepat dan mudah.') }}
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" novalidate>
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end mt-4">
                    <x-primary-button>
                        {{ __('Setel Ulang Kata Sandi') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
