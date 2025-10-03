@props([
    'id',
    'name',
    'label' ,
    'preview' => null,
    'acceptedFormats' => 'SVG, PNG, JPG or GIF (MAX. 800x400px)'
])

<label for="{{ $name }}"
    class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-gray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500">

    <div class="flex flex-col items-center justify-center pt-5 pb-6">
        <div id="{{ $name }}-preview" class="mt-2">
            @if ($preview)
                <img src="{{ $preview }}" alt="Uploaded Image" class="mt-2 w-32 h-auto rounded">
            @endif
        </div>

        <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
            <span class="font-semibold">{{ $label }}</span>
        </p>

        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $acceptedFormats }}</p>
    </div>

    <input id="{{ $name }}" type="file" class="hidden" name="{{ $name }}"
        onchange="previewImage(event, '{{ $name }}-preview')" />

    @error($name)
        <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
    @enderror
</label>

