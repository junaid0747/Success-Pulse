<form action="{{ route('admin.basic.setting.logo.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
        Logos
      </h4>
    <div class="flex items-center justify-between w-full mt-4">
        <!-- Nav Logo -->

            <x-file-upload id="dropzone-nav-logo" name="nav_logo"
            preview="{{ $setting->nav_logo ?? '' }}" label="Upload Nav Logo" />

        <!-- Footer Logo -->
        <x-file-upload id="dropzone-footer-logo" name="footer_logo"
            preview="{{ $setting->footer_logo ?? '' }}" label="Upload Footer Logo" />
    </div>

    <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
        <x-input-field label="Choose Nav Logo Alt" name="nav_logo_alt"
            value="{{ $setting->nav_logo_alt ?? '' }}" placeholder="Enter something" />
        <x-input-field label="Choose Footer Logo Alt" name="footer_logo_alt"
            value="{{ $setting->footer_logo_alt ?? '' }}" placeholder="Enter something" />
    </div>

    <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
        Submit
    </button>
</form>
