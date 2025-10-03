<form action="{{ route('admin.basic.setting.footer.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="my-8">
        <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
            Footer
          </h4>

          <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
              <!-- Heading One -->
              <label class="block text-sm flex-1 p-3">
                  <span class="text-gray-700 dark:text-gray-400">Contact</span>
                  <input
                      class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                      name="contact"
                      value="{{ old('contact', $setting->contact ?? '') }}"
                      placeholder="Enter something" />
                  @error('contact')
                      <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                  @enderror
              </label>
          </div>
          <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
              <label class="block text-sm flex-1 p-3">
                  <span class="text-gray-700 dark:text-gray-400">Email</span>
                  <input
                      class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                      name="email"
                      value="{{ old('email', $setting->email ?? '') }}"
                      placeholder="Enter something" />
                  @error('email')
                      <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                  @enderror
              </label>
          </div>

          <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
              <!-- Heading One -->
              <label class="block text-sm flex-1 p-3">
                  <span class="text-gray-700 dark:text-gray-400">Location</span>
                  <input
                      class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                      name="location"
                      value="{{ old('location', $setting->location ?? '') }}"
                      placeholder="Enter something" />
                  @error('location')
                      <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                  @enderror
              </label>
          </div>

          <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
              Submit
          </button>
    </div>

</form>
