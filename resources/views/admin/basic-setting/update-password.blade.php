<form action="{{ route('admin.basic.setting.update.password') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="my-8">
        <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
            Update Password
        </h4>

        <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
            <!-- Heading One -->
            <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">Current Password</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="current_password"
                    value="{{ old('current_password', $caseStudiesPageContent->current_password ?? '') }}"
                    placeholder="Enter something" />
                @error('current_password')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>
            <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">New Password</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="new_password" value="{{ old('new_password', $caseStudiesPageContent->new_password ?? '') }}"
                    placeholder="Enter something" />
                @error('new_password')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>
            <label class="block text-sm flex-1 p-3">
                <span class="text-gray-700 dark:text-gray-400">New Password Confirmation</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="new_password_confirmation"
                    value="{{ old('new_password_confirmation', $caseStudiesPageContent->new_password_confirmation ?? '') }}"
                    placeholder="Enter something" />
            </label>
        </div>



        <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
            Submit
        </button>
    </div>

</form>
