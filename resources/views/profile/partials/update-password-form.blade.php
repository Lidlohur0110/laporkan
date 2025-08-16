<section>
    <header>
        <h2 class="text-2xl font-medium text-gray-900 dark:text-gray-100">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
            {{ __('Pastikan kata sandi kamu kuat agar tetap aman') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-8">
        @csrf
        @method('put')

        @php
            $passwordFields = [
                ['id' => 'current_password', 'label' => 'Password saat ini', 'name' => 'current_password'],
                ['id' => 'new_password', 'label' => 'Password baru', 'name' => 'password'],
                ['id' => 'confirm_password', 'label' => 'Konfirmasi Password', 'name' => 'password_confirmation'],
            ];
        @endphp

        @foreach ($passwordFields as $field)
        <div class="mt-4">
            <x-input-label for="{{ $field['id'] }}" :value="__($field['label'])" class="font-semibold text-gray-800 dark:text-gray-200" />

            <div class="relative flex items-center">
                <input id="{{ $field['id'] }}" name="{{ $field['name'] }}" type="password"
                    class="mt-2 block w-full rounded-lg border-gray-300 dark:border-gray-600 focus:ring-indigo-600 focus:border-indigo-600 pr-10"
                    autocomplete="off"
                    data-toggle-password />

                <span class="absolute right-0 top-1/2 transform -translate-y-1/2 pr-3 cursor-pointer toggle-password" data-target="{{ $field['id'] }}">
                    <i class="fa-solid fa-eye text-gray-500 text-base" id="icon-{{ $field['id'] }}"></i>
                </span>
            </div>

            <x-input-error :messages="$errors->updatePassword->get($field['name'])" class="mt-2" />
        </div>

        @endforeach





        {{-- <div>
            <x-input-label for="update_password_current_password" :value="__('Password saat ini')" class="font-semibold text-gray-800 dark:text-gray-200" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-2 block w-full rounded-lg border-gray-300 dark:border-gray-600 focus:ring-indigo-600 focus:border-indigo-600" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('Password baru')" class="font-semibold text-gray-800 dark:text-gray-200" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-2 block w-full rounded-lg border-gray-300 dark:border-gray-600 focus:ring-indigo-600 focus:border-indigo-600" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Konfirmasi Password')" class="font-semibold text-gray-800 dark:text-gray-200" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-2 block w-full rounded-lg border-gray-300 dark:border-gray-600 focus:ring-indigo-600 focus:border-indigo-600" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div> --}}

        <div class="flex items-center gap-4">
            <x-primary-button class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">{{ __('Simpan') }}</x-primary-button>
            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm text-green-600 dark:text-green-400"
                >{{ __('Berhasil Tersimpan') }}</p>
            @endif
        </div>
    </form>
</section>



{{-- <section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Pastikan kata sandi kamu kuat agar tetap aman') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Password saat ini')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-2 block w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('Password baru')" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Konfirmasi Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">{{ __('Simpan') }}</x-primary-button>
            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm text-green-600 dark:text-green-400"
                >{{ __('Berhasil Tersimpan') }}</p>
            @endif
        </div>
    </form>
</section> --}}
