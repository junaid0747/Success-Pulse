<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout_admin')
@section('content')
    <main class="h-full pb-16 overflow-y-auto">
        <div class="container px-6 mx-auto grid">
            <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
                Courses
            </h2>
            <!-- General elements -->
            <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
                Create
            </h4>
            <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="flex items-center justify-center w-full mt-4">
                        <x-file-upload id="dropzone-image" name="image" preview="{{ $course->image ?? '' }}"
                            label="Upload image" />
                    </div>
                    <x-input-field label="Image Alt" name="image_alt" value="{{ $course->image_alt ?? '' }}"
                        placeholder="Enter something" />

                    @include('admin.partials.category-subcategory-select')

                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Heading</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="heading" value="{{ old('heading') }}" placeholder="heading" />
                        @error('heading')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">
                            Status
                        </span>
                        <select
                            class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"
                            name="status">
                            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published
                            </option>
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
                            <option value="Popular" {{ old('type') === 'Popular' ? 'selected' : '' }}>Popular</option>
                            <option value="Latest" {{ old('type') === 'Latest' ? 'selected' : '' }}>Latest</option>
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
                            <option value="All" {{ old('region') === 'All' ? 'selected' : '' }}>All</option>
                            <option value="North America" {{ old('region') === 'North America' ? 'selected' : '' }}>North
                                America</option>
                            <option value="Europe" {{ old('region') === 'Europe' ? 'selected' : '' }}>Europe</option>
                            <option value="Asia" {{ old('region') === 'Asia' ? 'selected' : '' }}>Asia</option>
                            <option value="Africa" {{ old('region') === 'Africa' ? 'selected' : '' }}>Africa</option>
                            <option value="South America" {{ old('region') === 'South America' ? 'selected' : '' }}>South
                                America</option>
                        </select>
                        @error('region')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Short Description</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="short_description" value="{{ old('short_description') }}"
                            placeholder="short description" />
                        @error('short_description')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">
                            Tag
                        </span>
                        <select
                            class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"
                            name="tag">
                            <option value="Free" {{ old('tag') === 'Free' ? 'selected' : '' }}>Free</option>
                            <option value="Most Popular" {{ old('tag') === 'Most Popular' ? 'selected' : '' }}>Most Popular
                            </option>
                            <option value="Featured" {{ old('tag') === 'Featured' ? 'selected' : '' }}>Featured</option>
                            <option value="50% OFF" {{ old('tag') === '50% OFF' ? 'selected' : '' }}>50% OFF</option>
                            <option value="70% OFF" {{ old('tag') === '70%' ? 'selected' : '' }}>70%</option>
                        </select>
                        @error('tag')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Course Price</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="course_price" value="{{ old('course_price') }}" placeholder="course price" />
                        @error('course_price')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror

                    </label>
                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Course discount Price</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="course_discount_price" value="{{ old('course_discount_price') }}"
                            placeholder="course discount price" />
                        @error('course_discount_price')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>


                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Duration</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="duration" value="{{ old('duration') }}" placeholder="duration" />
                        @error('duration')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Study</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="study" value="{{ old('study') }}" placeholder="study" />
                        @error('study')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Requirements</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="requirements" value="{{ old('requirements') }}" placeholder="requirements" />
                        @error('requirements')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Certificate</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="certificate" value="{{ old('certificate') }}" placeholder="certificate" />
                        @error('certificate')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Enrolled</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="enrolled" value="{{ old('enrolled') }}" placeholder="enrolled" />
                        @error('enrolled')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Rating</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="rating" value="{{ old('rating') }}" placeholder="rating" />
                        @error('rating')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Redirect Url</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="redirect_url" value="{{ old('redirect_url') }}" placeholder="redirect_url" />
                        @error('redirect_url')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Slug</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="slug" value="{{ old('slug') }}" placeholder="slug" />
                        @error('slug')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Meta Title</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="meta_title" value="{{ old('meta_title') }}" placeholder="meta_Title" />
                        @error('meta_title')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Meta Description</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="meta_description" value="{{ old('meta_description') }}" placeholder="meta_description" />
                        @error('meta_description')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Meta Keywords</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="meta_keywords" value="{{ old('meta_keywords') }}" placeholder="meta_keywords" />
                        @error('meta_keywords')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>


                    <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
                        Submit
                    </button>
                </form>
            </div>
        </div>
    </main>
@endsection
