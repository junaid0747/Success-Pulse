 <!-- service page tab -->
 <div id="about-us-page" class="tab-pane hidden">
     <form action="{{ route('admin.setting.about.us.page.content.store') }}" method="POST" enctype="multipart/form-data">
         @csrf

         <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
             Header Section
         </h4>
         <div class="flex items-center justify-between w-full mt-4">
             <!-- Nav Logo -->
             <label for="dropzone-header-image-about-us"
                 class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-gray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500">
                 <div class="flex flex-col items-center justify-center pt-5 pb-6">
                     <div id="header-image-about-us-preview" class="mt-2">
                         @if (isset($aboutUsPageContent->header_image))
                             <img src="{{ $aboutUsPageContent->header_image }}" alt="Nav Logo" class="mt-2 w-32 h-auto rounded">
                         @endif
                     </div>
                     <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold">Click to
                             upload</span>
                         or drag and drop</p>
                     <p class="text-xs text-gray-500 dark:text-gray-400">SVG, PNG, JPG or GIF (MAX. 800x400px)</p>
                 </div>
                 <input id="dropzone-header-image-about-us" type="file" class="hidden" name="header_image"
                     onchange="previewImage(event, 'header-image-about-us-preview')" />

                 @error('header_image')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>

         </div>
         <x-input-field label="Choose Header Image Alt" name="header_image_alt"
        value="{{ $aboutUsPageContent->header_image_alt ?? '' }}" placeholder="Enter something" />

         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <!-- Heading One -->
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Heading One</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="header_heading_one" value="{{ old('header_heading_one', $aboutUsPageContent->header_heading_one ?? '') }}"
                     placeholder="Enter somthing" />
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
                     name="header_description" value="{{ old('header_description', $aboutUsPageContent->header_description ?? '') }}"
                     placeholder="Enter somthing" />
                 @error('header_description')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
         </div>
         <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
             Core Values and Mission Section
         </h4>
         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <!-- Heading One -->
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Heading One</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="values_and_mission_heading_one"
                     value="{{ old('values_and_mission_heading_one', $aboutUsPageContent->values_and_mission_heading_one ?? '') }}"
                     placeholder="Enter somthing" />
                 @error('values_and_mission_heading_one')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
         </div>

         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <!-- Heading One -->
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Description</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="values_and_mission_description"
                     value="{{ old('values_and_mission_description', $aboutUsPageContent->values_and_mission_description ?? '') }}"
                     placeholder="Enter somthing" />
                 @error('values_and_mission_description')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
         </div>

         <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
             Story and Vision Section
         </h4>

         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <!-- Heading One -->
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Heading One</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="story_and_vision_heading_one"
                     value="{{ old('story_and_vision_heading_one', $aboutUsPageContent->story_and_vision_heading_one ?? '') }}"
                     placeholder="Enter somthing" />
                 @error('story_and_vision_heading_one')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Heading Two</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="story_and_vision_heading_two"
                     value="{{ old('story_and_vision_heading_two', $aboutUsPageContent->story_and_vision_heading_two ?? '') }}"
                     placeholder="Enter somthing" />
                 @error('story_and_vision_heading_two')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Description</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="story_and_vision_description"
                     value="{{ old('story_and_vision_description', $aboutUsPageContent->story_and_vision_description ?? '') }}"
                     placeholder="Enter somthing" />
                 @error('story_and_vision_description')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
         </div>
         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">

             {{-- <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Founded In Year</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="story_and_vision_founder_in_year"
                     value="{{ old('story_and_vision_founder_in_year', $aboutUsPageContent->story_and_vision_founder_in_year ?? '') }}"
                     placeholder="Enter somthing" />
                 @error('story_and_vision_founder_in_year')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label> --}}
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Founded In description</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="story_and_vision_founder_in_description"
                     value="{{ old('story_and_vision_founder_in_description', $aboutUsPageContent->story_and_vision_founder_in_description ?? '') }}"
                     placeholder="Enter somthing" />
                 @error('story_and_vision_founder_in_description')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
             {{-- <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Certifications Number</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="story_and_vision_certifications_number"
                     value="{{ old('story_and_vision_certifications_number', $aboutUsPageContent->story_and_vision_certifications_number ?? '') }}"
                     placeholder="Enter somthing" />
                 @error('story_and_vision_certifications_number')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label> --}}
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Certifications Description</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="story_and_vision_certifications_description"
                     value="{{ old('story_and_vision_certifications_description', $aboutUsPageContent->story_and_vision_certifications_description ?? '') }}"
                     placeholder="Enter somthing" />
                 @error('story_and_vision_certifications_description')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>

         </div>
         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">

            {{-- <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">Countries Number</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="story_and_vision_countries_number"
                    value="{{ old('story_and_vision_countries_number', $aboutUsPageContent->story_and_vision_countries_number ?? '') }}"
                    placeholder="Enter somthing" />
                @error('story_and_vision_countries_number')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label> --}}
            <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">Countries Description</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="story_and_vision_countries_description"
                    value="{{ old('story_and_vision_countries_description', $aboutUsPageContent->story_and_vision_countries_description ?? '') }}"
                    placeholder="Enter somthing" />
                @error('story_and_vision_countries_description')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>
            {{-- <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">Certified Number</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="story_and_vision_certified_number"
                    value="{{ old('story_and_vision_certified_number', $aboutUsPageContent->story_and_vision_certified_number ?? '') }}"
                    placeholder="Enter somthing" />
                @error('story_and_vision_certified_number')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label> --}}
            <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">Certified Description</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="story_and_vision_certified_description"
                    value="{{ old('story_and_vision_certified_description', $aboutUsPageContent->story_and_vision_certified_description ?? '') }}"
                    placeholder="Enter somthing" />
                @error('story_and_vision_certified_description')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>
        </div>
        <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">

            <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">Active Learners</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="story_and_vision_active_learners"
                    value="{{ old('story_and_vision_active_learners', $aboutUsPageContent->story_and_vision_active_learners ?? '') }}"
                    placeholder="Enter somthing" />
                @error('story_and_vision_active_learners')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>

        </div>
         <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
             Submit
         </button>
     </form>
 </div>
