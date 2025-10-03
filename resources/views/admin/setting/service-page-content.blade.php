 <!-- service page tab -->
 <div id="service-page" class="tab-pane hidden">
     <form action="{{ route('admin.setting.service.page.content.store') }}" method="POST" enctype="multipart/form-data">
         @csrf

         <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
             Main Section
         </h4>
         <div class="flex items-center justify-center w-full mt-4">

             <x-file-upload id="dropzone-main-image" name="main_image"
                 preview="{{ $servicePageContent->main_image ?? '' }}" label="Upload main image" />
         </div>
         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <x-input-field label="Main image Alt" name="main_image_alt"
                 value="{{ $servicePageContent->main_image_alt ?? '' }}" placeholder="Enter something" />
         </div>

         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Heading One</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="main_heading_one"
                     value="{{ old('main_heading_one', $servicePageContent->main_heading_one ?? '') }}"
                     placeholder="Enter something" />
                 @error('main_heading_one')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>

             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Heading Two</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="main_heading_two"
                     value="{{ old('main_heading_two', $servicePageContent->main_heading_two ?? '') }}"
                     placeholder="Enter something" />
                 @error('main_heading_two')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
         </div>
         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Body text / Description</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="main_description"
                     value="{{ old('main_description', $servicePageContent->main_description ?? '') }}"
                     placeholder="Enter something" />
                 @error('main_description')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
         </div>
         <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
             AI and Consulting Services Section
         </h4>
         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Heading One</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="ai_consulting_services_heading_one"
                     value="{{ old('ai_consulting_services_heading_one', $servicePageContent->ai_consulting_services_heading_one ?? '') }}"
                     placeholder="Enter something" />
                 @error('ai_consulting_services_heading_one')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>

             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Heading Two</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="ai_consulting_services_heading_two"
                     value="{{ old('ai_consulting_services_heading_two', $servicePageContent->ai_consulting_services_heading_two ?? '') }}"
                     placeholder="Enter something" />
                 @error('ai_consulting_services_heading_two')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
         </div>
         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Body text / Description</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="ai_consulting_services_description"
                     value="{{ old('ai_consulting_services_description', $servicePageContent->ai_consulting_services_description ?? '') }}"
                     placeholder="Enter something" />
                 @error('ai_consulting_services_description')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
         </div>

         <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
             Why Choose A&I Section
         </h4>
         <div class="flex items-center justify-between w-full mt-4">
             <x-file-upload id="dropzone-choose-ai-main-one" name="choose_ai_image_one"
                 preview="{{ $servicePageContent->choose_ai_image_one ?? '' }}" label="Upload main image" />
             <x-file-upload id="dropzone-choose-ai-main-two" name="choose_ai_image_two"
                 preview="{{ $servicePageContent->choose_ai_image_two ?? '' }}" label="Upload main image" />
         </div>
         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <x-input-field label="Choose AI Image One Alt" name="choose_ai_image_one_alt"
                 value="{{ $servicePageContent->choose_ai_image_one_alt ?? '' }}" placeholder="Enter something" />
             <x-input-field label="Choose AI Image Two Alt" name="choose_ai_image_two_alt"
                 value="{{ $servicePageContent->choose_ai_image_two_alt ?? '' }}" placeholder="Enter something" />
         </div>
         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Heading One</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="choose_ai_heading_one"
                     value="{{ old('choose_ai_heading_one', $servicePageContent->choose_ai_heading_one ?? '') }}"
                     placeholder="Enter something" />
                 @error('choose_ai_heading_one')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>

             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Heading Two</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="choose_ai_heading_two"
                     value="{{ old('choose_ai_heading_two', $servicePageContent->choose_ai_heading_two ?? '') }}"
                     placeholder="Enter something" />
                 @error('choose_ai_heading_two')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
         </div>
         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Body text / Description</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="choose_ai_description"
                     value="{{ old('choose_ai_description', $servicePageContent->choose_ai_description ?? '') }}"
                     placeholder="Enter something" />
                 @error('choose_ai_description')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
         </div>

         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Experience</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="choose_ai_experience"
                     value="{{ old('choose_ai_experience', $servicePageContent->choose_ai_experience ?? '') }}"
                     placeholder="Enter something" />
                 @error('choose_ai_experience')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>

             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Projects</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="choose_ai_projects"
                     value="{{ old('choose_ai_projects', $servicePageContent->choose_ai_projects ?? '') }}"
                     placeholder="Enter something" />
                 @error('choose_ai_projects')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Clients</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="choose_ai_clients"
                     value="{{ old('choose_ai_clients', $servicePageContent->choose_ai_clients ?? '') }}"
                     placeholder="Enter something" />
                 @error('choose_ai_clients')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
         </div>

         <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
             Our Success Stories
         </h4>

         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Heading One</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="success_stories_heading_one"
                     value="{{ old('success_stories_heading_one', $servicePageContent->success_stories_heading_one ?? '') }}"
                     placeholder="Enter something" />
                 @error('success_stories_heading_one')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>

             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Heading Two</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="success_stories_heading_two"
                     value="{{ old('success_stories_heading_two', $servicePageContent->success_stories_heading_two ?? '') }}"
                     placeholder="Enter something" />
                 @error('success_stories_heading_two')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
         </div>
         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Body text / Description</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="success_stories_description"
                     value="{{ old('success_stories_description', $servicePageContent->success_stories_description ?? '') }}"
                     placeholder="Enter something" />
                 @error('success_stories_description')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
         </div>
         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Success Stories Number</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="success_stories_number"
                     value="{{ old('success_stories_number', $servicePageContent->success_stories_number ?? '') }}"
                     placeholder="Short number" />
                 @error('success_stories_number')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
         </div>

         <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
             Consulting Process Section
         </h4>

         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">

             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Heading One</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="consulting_process_heading_one"
                     value="{{ old('consulting_process_heading_one', $servicePageContent->consulting_process_heading_one ?? '') }}"
                     placeholder="Enter something" />
                 @error('consulting_process_heading_one')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>

             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Heading Two</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="consulting_process_heading_two"
                     value="{{ old('consulting_process_heading_two', $servicePageContent->consulting_process_heading_two ?? '') }}"
                     placeholder="Enter something" />
                 @error('consulting_process_heading_two')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
         </div>
         <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
             <label class="block text-sm flex-1 p-3">
                 <span class="text-gray-700 dark:text-gray-400">Body text / Description</span>
                 <input
                     class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                     name="consulting_process_description"
                     value="{{ old('consulting_process_description', $servicePageContent->consulting_process_description ?? '') }}"
                     placeholder="Enter something" />
                 @error('consulting_process_description')
                     <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                 @enderror
             </label>
         </div>

         <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
             Submit
         </button>
     </form>
 </div>
