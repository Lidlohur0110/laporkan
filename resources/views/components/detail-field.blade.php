@props(['label', 'value', 'textarea' => false])

<div>
    <label class="block font-semibold mb-1">{{ $label }}</label>
    @if ($textarea)
        <textarea readonly class="bg-gray-100 text-gray-700 w-full rounded-lg p-2 border border-gray-300" rows="3">{{ $value }}</textarea>
    @else
        <input type="text" readonly class="bg-gray-100 text-gray-700 w-full rounded-lg p-2 border border-gray-300" value="{{ $value }}">
    @endif
</div>
