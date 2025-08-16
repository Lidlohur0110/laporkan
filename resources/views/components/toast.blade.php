@if (session('create_success') || session('update_success') || session('delete_success'))
    @php
        $type = session('create_success') ? 'success' : (session('update_success') ? 'success' : 'error');
        $message = session('create_success') ?? session('update_success') ?? session('delete_success');
        $bgColor = $type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
        $icon = $type === 'success'
            ? '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>'
            : '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>';
    @endphp

    <div
    x-data="{ show: true }"
    x-init="setTimeout(() => show = false, 4000)"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 scale-90 translate-y-4"
    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
    x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
    x-transition:leave-end="opacity-0 scale-90 translate-y-4"
    class="fixed top-24 left-1/2 -translate-x-1/2 z-50 w-fit max-w-xs px-4"
    >
        <div class="flex items-center gap-3 px-4 py-3 rounded-xl shadow-md {{ $bgColor }}">
            {!! $icon !!}
            <span class="text-sm font-medium">
                {{ $message }}
            </span>
        </div>

    </div>

@endif
