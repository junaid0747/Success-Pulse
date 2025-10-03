    {{-- <label class="block mt-4 text-sm">
                <span class="text-gray-700 dark:text-gray-400">
                    Category
                </span>
                <select id="categorySelect"
                    class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"
                    name="category_id">
                    <option value="">Select Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $interview->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="block mt-4 text-sm">
                <span class="text-gray-700 dark:text-gray-400">
                    Subcategory
                </span>
                <select id="subcategorySelect"
                    class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"
                    name="subcategory_id">
                    <option value="">Select Subcategory</option>
                    @foreach ($subcategories as $subcategory)
                        <option value="{{ $subcategory->id }}"
                            {{ old('subcategory_id', $interview->subcategory_id) == $subcategory->id ? 'selected' : '' }}>
                            {{ $subcategory->name }}
                        </option>
                    @endforeach
                </select>
            </label> --}}


    @if (Route::is([
            'admin.blogs.edit',
            'admin.interviews.edit',
            'admin.business.ideas.edit',
            'admin.business.news.edit',
            'admin.success.stories.edit',
            'admin.courses.edit',
            'admin.resources.edit',
            'admin.book.edit',

        ]))
        @foreach ($selectedCategories ?? [null] as $index => $selectedCategory)
            <div class="category-subcategory-row">
                <label class="block mt-4 text-sm">
                    <span class="text-gray-700 dark:text-gray-400">Category</span>
                    <select
                        class="categorySelect block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select"
                        name="category_id[{{ $index }}]">
                        <option value="">Select Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ $selectedCategory == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="block mt-4 text-sm">
                    <span class="text-gray-700 dark:text-gray-400">Subcategory</span>
                    <select
                        class="subcategorySelect block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select"
                        name="subcategory_id[{{ $index }}]">
                        <option value="">Select Subcategory</option>
                        @foreach ($selectedSubcategories as $subcat)
                            <option value="{{ $subcat }}" selected>
                                {{ \App\Models\SubCategory::find($subcat)->name ?? '' }}</option>
                        @endforeach
                    </select>
                </label>

                <button type="button" class="remove-row text-red-600 mt-6">Remove</button>
            </div>
        @endforeach
    @endif
    <div id="category-subcategory-container">
        <div class="category-subcategory-row">
            <label class="block mt-4 text-sm">
                <span class="text-gray-700 dark:text-gray-400">Category</span>
                <select
                    class="categorySelect block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select"
                    name="category_id[]">
                    <option value="">Select Category</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </label>

            <label class="block mt-4 text-sm">
                <span class="text-gray-700 dark:text-gray-400">Subcategory</span>
                <select
                    class="subcategorySelect block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select"
                    name="subcategory_id[]">
                    <option value="">Select Subcategory</option>
                </select>
            </label>

            <button type="button" class="remove-row  text-red-600 mt-6">Remove</button>
        </div>
    </div>
    <button type="button" id="add-category" class="mt-4 p-2 bg-blue-500 text-white">Add More Category </button>

    <div class="mt-4">
        <h3 class="text-black dark:text-gray-400 mb-2">Tags</h3>
        <div id="tag-container">
            @foreach ($tags as $tag)
                <button type="button" class="tag-button p-2  dark:text-purple-400 border rounded-lg border-purple-400"
                    data-tag="{{ $tag->name }}">
                    {{ $tag->name }}
                </button>
            @endforeach
        </div>

        @if (Route::is([
                'admin.blogs.edit',
                'admin.interviews.edit',
                'admin.business.ideas.edit',
                'admin.business.news.edit',
                'admin.success.stories.edit',
                'admin.courses.edit',
                'admin.resources.edit',
                'admin.book.edit',
            ]))
            <input type="text" id="tags-input" name="tags" hidden
                value="{{ implode(',', $relatedTags->pluck('name')->toArray()) }}">
            <ul id="selected-tags-list">
                @foreach ($relatedTags as $tag)
                    <li class="selected-tag" data-tag="{{ $tag->name }}">
                        {{ $tag->name }}
                        <button type="button" class="remove-tag">x</button>
                    </li>
                @endforeach
            </ul>
        @else
            <input type="text" id="tags-input" name="tags" hidden>

            <!-- Display selected tags -->
            <div id="selected-tags-container">
                <ul id="selected-tags-list"></ul>
            </div>
        @endif
    </div>
