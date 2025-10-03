@extends('layout.mainlayout_admin')

@section('content')
    <main class="h-full pb-16 overflow-y-auto">
        <div class="container px-6 mx-auto grid">
            <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
                Manage Roles & Permissions
            </h2>

            @if (session('success'))
                <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-800 dark:text-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Create Role Form -->
            <div class="p-4 mb-6 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">Create Role</h4>
                <form method="POST" action="{{ route('admin.roles.create') }}">
                    @csrf
                    <label class="block text-sm">
                        <span class="text-white dark:text-gray-400">Role Name</span>
                        <input type="text" name="name"
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 form-input" required>
                    </label>
                    <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
                        Create Role
                    </button>

                </form>
            </div>

            <!-- Create Permission Form -->
            <div class="p-4 mb-6 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">Create Permission</h4>
                <form method="POST" action="{{ route('admin.permissions.create') }}">
                    @csrf
                    <label class="block text-sm">
                        <span class="text-white dark:text-gray-400">Permission Name</span>
                        <input type="text" name="name"
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 form-input" required>
                    </label>

                    <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
                        Create Permission
                    </button>
                </form>
            </div>

            <!-- Assign Permissions to Role -->
            <div class="p-4 mb-6 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">Assign Permissions to Role</h4>
                <form method="POST" action="{{ route('admin.roles.assign.permissions') }}">
                    @csrf
                    <label class="block text-sm">
                        <span class="text-white dark:text-gray-400">Select Role</span>
                        <select name="role_id"
                            class="block w-full mt-1 text-sm text-white dark:border-gray-600 dark:bg-gray-700 form-select"
                            required>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="block text-sm mt-4">
                        <span class="text-white dark:text-gray-400">Select Permissions</span>
                        <!-- Check All Checkbox -->
                        <div class="flex items-center space-x-2 mt-2">
                            <input type="checkbox" id="checkAll"
                                class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                            <span class="text-white dark:text-gray-400 font-semibold">Check All</span>
                        </div>

                        <div class="grid grid-cols-4 gap-4 mt-2">
                            @foreach ($permissions as $permission)
                                <label class="items-center space-x-2">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                        class="permission-checkbox rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                                    <span class="text-white dark:text-gray-400">{{ $permission->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </label>

                    <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
                        Assign Permissions
                    </button>
                </form>

                <!-- JavaScript for Check All functionality -->
                <script>
                    document.getElementById('checkAll').addEventListener('click', function() {
                        let checkboxes = document.querySelectorAll('.permission-checkbox');
                        checkboxes.forEach(checkbox => checkbox.checked = this.checked);
                    });

                    document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
                        checkbox.addEventListener('change', function() {
                            let allChecked = document.querySelectorAll('.permission-checkbox:checked').length ===
                                document.querySelectorAll('.permission-checkbox').length;
                            document.getElementById('checkAll').checked = allChecked;
                        });
                    });
                </script>

            </div>

            <!-- Assign Role to User -->
            <div class="p-4 mb-6 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">Assign Role to User</h4>
                <form method="POST" action="{{ route('admin.users.assign.role') }}">
                    @csrf
                    <label class="block text-sm">
                        <span class="text-white dark:text-gray-400">Select User</span>
                        <select name="user_id"
                            class="block w-full mt-1 text-sm  text-white dark:border-gray-600 dark:bg-gray-700 form-select"
                            required>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm mt-4">
                        <span class="text-white dark:text-gray-400">Select Role</span>
                        <select name="role_id"
                            class="block w-full mt-1 text-sm  text-white dark:border-gray-600 dark:bg-gray-700 form-select"
                            required>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </label>

                    <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
                        Assign Role
                    </button>
                </form>
            </div>

            <!-- Display Roles & Permissions -->
            <div class="p-4 mb-6 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">Existing Roles & Permissions</h4>
                <ul class="list-disc pl-5 text-gray-700 dark:text-gray-400">
                    @foreach ($roles as $role)
                        <li class="mb-2">
                            <strong>{{ $role->name }}</strong> - Permissions:
                            @foreach ($role->permissions as $permission)
                                <span
                                    class="px-2 py-1 text-xs font-semibold text-white bg-green-600 rounded-md">{{ $permission->name }}</span>
                            @endforeach
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

    </main>
@endsection
