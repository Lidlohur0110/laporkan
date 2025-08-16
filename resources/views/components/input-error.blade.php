@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'text-sm text-red-600 dark:text-red-400 space-y-1']) }}>
        @foreach ((array) $messages as $message)
            <li>
                @switch($message)
                    @case('The email field is required.')
                        Kolom email wajib diisi.
                        @break
                    @case('The password field is required.')
                        Kolom kata sandi wajib diisi.
                        @break
                    @case('The name field is required.')
                        Kolom nama wajib diisi.
                        @break
                    @default
                        {{ $message }}
                @endswitch
            </li>
        @endforeach
    </ul>
@endif

