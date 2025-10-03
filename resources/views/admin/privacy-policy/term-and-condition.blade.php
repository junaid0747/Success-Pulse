<form action="{{ route('admin.term.and.condition.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="my-8">
        <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
           Term and Condition
          </h4>

          <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
              <label class="block text-sm flex-1 p-3">
                  <span class="text-gray-700 dark:text-gray-400">Heading One</span>
                  <input
                      class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                      name="term_and_condition_heading_one"
                      value="{{ old('term_and_condition_heading_one', $privacyPolicy->term_and_condition_heading_one ?? '') }}"
                      placeholder="Enter something" />
                  @error('term_and_condition_heading_one')
                      <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                  @enderror
              </label>
          </div>


              <!-- Heading One -->
              <label class="block mt-4 text-sm">
                <span class="text-gray-700 dark:text-gray-400">Description One</span>
                <textarea name="term_and_condition_description_one" rows="3"
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 "
                    placeholder="Enter a term_and_condition_description_one">{{ old('term_and_condition_description_one', $privacyPolicy->term_and_condition_description_one ?? '') }}</textarea>
                @error('term_and_condition_description_one')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>


          {{-- <label class="block mt-4 text-sm">
              <span class="text-gray-700 dark:text-gray-400">Description two</span>
              <textarea name="term_and_condition_description_two" rows="3"
                  class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 "
                  placeholder="Enter a term_and_condition_description_two">{{ old('term_and_condition_description_two', $privacyPolicy->term_and_condition_description_two ?? '') }}</textarea>
              @error('term_and_condition_description_two')
                  <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
              @enderror
          </label> --}}


          <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
              Submit
          </button>
    </div>

</form>
