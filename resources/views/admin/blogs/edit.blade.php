<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout_admin')
@section('content')
    <main class="h-full pb-16 overflow-y-auto">
        <div class="container px-6 mx-auto grid">
            <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
                Blog
            </h2>
            <!-- General elements -->
            <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
                Create
            </h4>
            <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <!-- Use the PUT method for updates -->

                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Image</span>
                    </label>
                    <div class="flex items-center justify-center w-full mt-4">
                        <x-file-upload id="dropzone-image" name="image" preview="{{ $blog->image ?? '' }}"
                            label="image" />
                    </div>
                    <x-input-field label="Image alt" name="image_alt" value="{{ old('image_alt', $blog->image_alt) }}"
                        placeholder="Enter something" />

                    @include('admin.partials.category-subcategory-select')

                    <x-input-field label="Title" name="title" value="{{ old('title', $blog->title) }}"
                        placeholder="Enter something" />

                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">
                            Status
                        </span>
                        <select
                            class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"
                            name="status">
                            <option value="draft" {{ old('status', $blog->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $blog->status) === 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                        @error('status')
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
                            <option value="Popular" {{ old('type', $blog->type) === 'Popular' ? 'selected' : '' }}>Popular
                            </option>
                            <option value="Latest" {{ old('type', $blog->type) === 'Latest' ? 'selected' : '' }}>Latest
                            </option>
                        </select>
                        @error('type')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">
                            Region
                        </span>
                        <select
                            class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"
                            name="region">
                            <option value="All" {{ old('region', $blog->region) === 'All' ? 'selected' : '' }}>All
                            </option>
                            <option value="North America"
                                {{ old('region', $blog->region) === 'North America' ? 'selected' : '' }}>North America
                            </option>
                            <option value="Europe" {{ old('region', $blog->region) === 'Europe' ? 'selected' : '' }}>Europe
                            </option>
                            <option value="Asia" {{ old('region', $blog->region) === 'Asia' ? 'selected' : '' }}>Asia
                            </option>
                            <option value="Africa" {{ old('region', $blog->region) === 'Africa' ? 'selected' : '' }}>Africa
                            </option>
                            <option value="South America"
                                {{ old('region', $blog->region) === 'South America' ? 'selected' : '' }}>South America
                            </option>
                        </select>
                        @error('region')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                    <x-input-field label="Video Link" name="video_link" value="{{ $blog->video_link ?? '' }}"
                        placeholder="Enter something" />

                    <x-input-field label="Short content" name="short_content"
                        value="{{ old('short_content', $blog->short_content) }}" placeholder="Enter something" />

                    <div class="flex items-center justify-center w-full mt-4">
                        <x-file-upload label="Click to upload  content Image One "
                            id="{{ $blog->content_image_one ?? '' }}" name="content_image_one"
                            preview="{{ $blog->content_image_one ?? '' }}" label="content image one" />

                        <x-file-upload id="{{ $blog->content_image_two ?? '' }}" name="content_image_two"
                            preview="{{ $blog->content_image_two ?? '' }}" label="content image two" />
                    </div>
                    <div class="flex flex-row  py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
                        <x-input-field label="content image One Alt" name="content_image_one_alt"
                            value="{{ $blog->content_image_one_alt ?? '' }}" placeholder="Enter something" />

                        <x-input-field label="content image Two Alt" name="content_image_two_alt"
                            value="{{ $blog->content_image_two_alt ?? '' }}" placeholder="Enter something" />
                    </div>
                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">content One</span>
                        <textarea name="content_one" rows="3"
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 form-textarea"
                            placeholder="Enter a content_one">{{ old('content_one', $blog->content_one) }}</textarea>
                        @error('content_one')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">content two</span>
                        <textarea name="content_two" rows="3"
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 form-textarea"
                            placeholder="Enter a content_two">{{ old('content_two', $blog->content_two) }}</textarea>
                        @error('content_two')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="block text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Slug</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="slug" value="{{ old('slug', $blog->slug) }}" placeholder="slug" />
                        @error('slug')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                    <x-input-field label="Meta title" name="meta_title" value="{{ $blog->meta_title ?? '' }}"
                        placeholder="Enter something" />

                    <x-input-field label="Meta description" name="meta_description"
                        value="{{ $blog->meta_description ?? '' }}" placeholder="Enter something" />

                    <x-input-field label="Meta keywords" name="meta_keywords" value="{{ $blog->meta_keywords ?? '' }}"
                        placeholder="Enter something" />


                    <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
                        Submit
                    </button>
                </form>

            </div>
        </div>
    </main>
@endsection
