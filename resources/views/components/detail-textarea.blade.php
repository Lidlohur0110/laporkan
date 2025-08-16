@props(['label', 'value'])

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">{{ $label }}</label>
    <textarea readonly rows="3"
              class="w-full bg-gray-100 border border-gray-300 text-sm rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500">{{ $value }}</textarea>
</div>
