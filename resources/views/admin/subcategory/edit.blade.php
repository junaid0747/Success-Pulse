<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout_admin')
@section('content')
    <main class="h-full pb-16 overflow-y-auto">
        <div class="container px-6 mx-auto grid">
            <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
              Subcategory
            </h2>
            <!-- General elements -->
            <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
                Create
            </h4>
            <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <form action="{{ route('admin.subcategory.update', $subcategory->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <!-- Use the PUT method for updates -->



                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">
                            Category
                        </span>
                        <select
                            class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"
                            name="category_id">
                            @foreach ($category as $category)
                            <option value="{{  $category->id ?? '' }}" {{ old('category_id', $category->id) ==  $subcategory->category_id  ? 'selected' : '' }}>{{ $category->name ?? '' }}</option>
                            @endforeach


                        </select>
                        @error('category_id')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Name</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="name" value="{{ old('name', $subcategory->name) }}" placeholder="names" />
                        @error('name')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">
                            Type
                        </span>
                        <select
                            class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"
                            name="type">
                            <option value="Blogs"
                                {{ old('type', $subcategory->type) === 'Blogs' ? 'selected' : '' }}>Blogs</option>
                            <option value="Interviews"
                                {{ old('type', $subcategory->type) === 'Interviews' ? 'selected' : '' }}>Interviews</option>
                                <option value="Business Ideas"
                                {{ old('type', $subcategory->type) === 'Business Ideas' ? 'selected' : '' }}>Business Ideas</option>
                                <option value="Business News"
                                {{ old('type', $subcategory->type) === 'Business News' ? 'selected' : '' }}>Business News</option>
                                <option value="Success Stories"
                                {{ old('type', $subcategory->type) === 'Success Stories' ? 'selected' : '' }}>Success Stories</option>
                                <option value="Resources"
                                {{ old('type', $subcategory->type) === 'Resources' ? 'selected' : '' }}>Resources</option>
                                <option value="Courses"
                                {{ old('type', $subcategory->type) === 'Courses' ? 'selected' : '' }}>Courses</option>
                                <option value="Book"
                                {{ old('type', $subcategory->type) === 'Book' ? 'selected' : '' }}>Books</option>
                        </select>
                        @error('type')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Slug</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="slug" value="{{ old('slug', $subcategory->slug) }}" placeholder="slug" />
                        @error('slug')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Description</span>
                        <textarea
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="description" value="{{ old('description', $subcategory->description) }}" placeholder="description">
                            {{ old('description', $subcategory->description) }}
                        </textarea>
                        @error('description')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block text-sm">

                    <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
                        Submit
                    </button>
                </form>

            </div>
        </div>
    </main>
@endsection
