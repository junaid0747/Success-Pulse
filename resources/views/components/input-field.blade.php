@props([
    'label',
    'name',
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
])

<label class="block text-sm flex-1 ">
    <span class="text-gray-700 dark:text-gray-400">{{ $label }}</span>
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400
               focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
    />
    @error($name)
        <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
    @enderror
</label>
