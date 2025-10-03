 <!-- service page tab -->
 <div id="case-studies-page" class="tab-pane hidden">
    <form action="{{ route('admin.setting.case.studies.page.content.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
           Header Section
        </h4>
        <div class="flex items-center justify-between w-full mt-4">
            <!-- Nav Logo -->
            <label for="dropzone-header-image-case-studies"
                class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-gray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500">
                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                    <div id="header-image-case-studies-preview" class="mt-2">
                        @if (isset($caseStudiesPageContent->header_image))
                            <img src="{{  $caseStudiesPageContent->header_image }}" alt="Nav Logo" class="mt-2 w-32 h-auto rounded">
                        @endif
                    </div>
                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold">Click to upload</span>
                        or drag and drop</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">SVG, PNG, JPG or GIF (MAX. 800x400px)</p>
                </div>
                <input id="dropzone-header-image-case-studies" type="file" class="hidden" name="header_image" onchange="previewImage(event, 'header-image-case-studies-preview')" />

                @error('header_image')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>

        </div>
        <x-input-field label="Choose Header Image Alt" name="header_image_alt"
        value="{{ $caseStudiesPageContent->header_image_alt ?? '' }}" placeholder="Enter something" />

        <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
            <!-- Heading One -->
            <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">Heading One</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="header_heading_one"
                    value="{{ old('header_heading_one', $caseStudiesPageContent->header_heading_one ?? '') }}"
                    placeholder="Enter something" />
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
                    value="{{ old('header_description', $caseStudiesPageContent->header_description ?? '') }}"
                    placeholder="Enter something" />
                @error('header_description')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>
        </div>
        <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
           Main Section
        </h4>
        <div class="flex items-center justify-between w-full mt-4">

            <label for="dropzone-main-image-case-studies"
                class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-gray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 m-8">
                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                    <div id="main-image-case-studies-preview" class="mt-2">
                        @if (isset($caseStudiesPageContent->main_image))
                            <img src="{{  $caseStudiesPageContent->main_image }}" alt="Nav Logo" class="mt-2 w-32 h-auto rounded">
                        @endif
                    </div>
                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold">Click to upload</span>
                        or drag and drop</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">SVG, PNG, JPG or GIF (MAX. 800x400px)</p>
                </div>
                <input id="dropzone-main-image-case-studies" type="file" class="hidden" name="main_image" onchange="previewImage(event, 'main-image-case-studies-preview')" />

                @error('main_image')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>
        </div>
        <x-input-field label="Choose Main Image Alt" name="main_image_alt"
        value="{{ $caseStudiesPageContent->main_image_alt ?? '' }}" placeholder="Enter something" />

        <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
            <!-- Heading One -->
            <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">Heading One</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="main_heading_one"
                    value="{{ old('main_heading_one', $caseStudiesPageContent->main_heading_one ?? '') }}"
                    placeholder="Enter something" />
                @error('main_heading_one')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>
        </div>

        <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
            <!-- Heading One -->
            <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">Year of Experience A&I</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="main_year_of_experience"
                    value="{{ old('main_year_of_experience', $caseStudiesPageContent->main_year_of_experience ?? '') }}"
                    placeholder="Enter something" />
                @error('main_year_of_experience')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>
        </div>

        <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
            Case Studies Section
         </h4>

         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <!-- Heading One -->
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Heading One</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="case_studies_heading_one"
                     value="{{ old('case_studies_heading_one', $caseStudiesPageContent->case_studies_heading_one ?? '') }}"
                     placeholder="Enter something" />
                 @error('case_studies_heading_one')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
             <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">Description</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="case_studies_description"
                    value="{{ old('case_studies_description', $caseStudiesPageContent->case_studies_description ?? '') }}"
                    placeholder="Enter something" />
                @error('case_studies_description')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>
         </div>
        <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
            Submit
        </button>
    </form>
</div>
