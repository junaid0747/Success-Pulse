 <!-- Landing page tab -->
 <div id="landing-page" class="tab-pane ">
    <form action="{{ route('admin.setting.interviews.page.setting.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
            Main Section
        </h4>
        <div class="flex items-center justify-between w-full mt-4">
            <x-file-upload id="dropzone-image" name="image"
            preview="{{ $interviewsPageSetting->image ?? '' }}" label="Upload image" />


        </div>
        <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
            <!-- Heading One -->
            <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">Heading</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="heading"
                    value="{{ old('heading', $interviewsPageSetting->heading ?? '') }}"
                    placeholder="Heading" />
                @error('heading')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>

            <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">Body text / Description</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="description"
                    value="{{ old('description', $interviewsPageSetting->description ?? '') }}"
                    placeholder="Description" />
                @error('description')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>

        </div>


        <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
            Submit
        </button>
    </form>
</div>
