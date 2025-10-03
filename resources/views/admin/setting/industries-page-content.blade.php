 <!-- service page tab -->
 <div id="industries-page" class="tab-pane hidden">
    <form action="{{ route('admin.setting.industries.page.content.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
           Header Section
        </h4>
        <div class="flex items-center justify-between w-full mt-4">
            <x-file-upload id="dropzone-header-image" name="header_image"
            preview="{{ $industriesPageContent->header_image ?? '' }}" label="Upload header image" />


        </div>
        <x-input-field label="Choose Header Image Alt" name="header_image_alt"
        value="{{ $industriesPageContent->header_image_alt ?? '' }}" placeholder="Enter something" />
        <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
            <!-- Heading One -->
            <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">Heading One</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="header_heading_one"
                    value="{{ old('header_heading_one', $industriesPageContent->header_heading_one ?? '') }}"
                    placeholder="Short Description" />
                @error('header_heading_one')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>
        </div>
        <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
            <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">Body text / Description</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="header_description"
                    value="{{ old('header_description', $industriesPageContent->header_description ?? '') }}"
                    placeholder="Short Description" />
                @error('header_description')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>
        </div>
        <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
           Main Section
        </h4>
        <div class="flex items-center justify-between w-full mt-4">
            <x-file-upload id="dropzone-main-image-center" name="main_image_center"
            preview="{{ $industriesPageContent->main_image_center ?? '' }}" label="Upload main image center" />
            <x-file-upload id="dropzone-main-image-top" name="main_image_top"
            preview="{{ $industriesPageContent->main_image_top ?? '' }}" label="Upload main image top" />
            <x-file-upload id="dropzone-main-image-bottom" name="main_image_bottom"
            preview="{{ $industriesPageContent->main_image_bottom ?? '' }}" label="Upload main image bottom" />

        </div>
        <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
            <x-input-field label="Choose AI Image One Alt" name="main_image_center_alt"
                value="{{ $industriesPageContent->main_image_center_alt ?? '' }}" placeholder="Enter something" />
            <x-input-field label="Choose AI Image Two Alt" name="main_image_top_alt"
                value="{{ $industriesPageContent->main_image_top_alt ?? '' }}" placeholder="Enter something" />
                <x-input-field label="Choose AI Image Two Alt" name="main_image_bottom_alt"
                value="{{ $industriesPageContent->main_image_bottom_alt ?? '' }}" placeholder="Enter something" />

        </div>
        <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
            <!-- Heading One -->
            <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">Heading One</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="main_heading_one"
                    value="{{ old('main_heading_one', $industriesPageContent->main_heading_one ?? '') }}"
                    placeholder="Short Description" />
                @error('main_heading_one')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>
        </div>

        <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
            Submit
        </button>
    </form>
</div>
