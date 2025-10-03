<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout_admin')
@section('content')
    <main class="h-full pb-16 overflow-y-auto">
        <div class="container px-6 mx-auto grid">
            <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
                Business Ideas
            </h2>
            <!-- General elements -->
            <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
                Create
            </h4>
            <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <form action="{{ route('admin.business.ideas.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Image</span>
                    </label>
                    <div class="flex items-center justify-center w-full mt-4">

                        <x-file-upload id="dropzone-image" name="image" preview="{{ $businessIdeas->image ?? '' }}"
                            label="image" />
                    </div>
                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">image alt</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="image_alt" value="{{ old('image_alt') }}" placeholder="image_alt" />
                        @error('image_alt')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                    @include('admin.partials.category-subcategory-select')

                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Title</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="title" value="{{ old('title') }}" placeholder="Title" />
                        @error('title')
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
                            <option value="Draft" {{ old('status') === 'Draft' ? 'selected' : '' }}>Draft</option>
                            <option value="Published" {{ old('status') === 'Published' ? 'selected' : '' }}>Published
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
                        <span class="text-white dark:text-gray-400">Video link</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="video_link" value="{{ old('video_link') }}" placeholder="Video Link" />
                        @error('video_link')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Content</span>
                        <textarea name="content" rows="3"
                            class="block w-full mt-1 text-sm text-white dark:border-gray-600 dark:bg-gray-700 form-textarea"
                            placeholder="Enter a content">{{ old('content') }}</textarea>
                        @error('content')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">
                            Payment Type
                        </span>
                        <select
                            class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"
                            name="payment_type">
                            <option value="Free" {{ old('payment_type') === 'Free' ? 'selected' : '' }}>Free</option>
                            <option value="Paid" {{ old('payment_type') === 'Paid' ? 'selected' : '' }}>Paid</option>
                        </select>
                        @error('payment_type')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Price</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="price" value="{{ old('price') }}" placeholder="price" />
                        @error('price')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Document Name</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="document_name" value="{{ old('document_name') }}" placeholder="document_name" />
                        @error('document_name')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block mt-4 text-sm">
                        <span class="text-white dark:text-gray-400">Upload Document</span>
                    </label>
                    <input type="file" name="document"
                        class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 form-input"
                        accept=".pdf,.doc,.docx,.txt">
                    @error('document')
                        <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                    @enderror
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
                            name="meta_description" value="{{ old('meta_description') }}"
                            placeholder="meta_description" />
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
