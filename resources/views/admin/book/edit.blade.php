<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout_admin')
@section('content')
    <main class="h-full pb-16 overflow-y-auto">
        <div class="container px-6 mx-auto grid">
            <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
                Book
            </h2>
            <!-- General elements -->
            <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
                Create
            </h4>
            <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-8">
                <form action="{{ route('admin.book.update', $book->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <!-- Use the PUT method for updates -->

                    <div class="flex items-center justify-center w-full my-4">
                        <x-file-upload id="dropzone-image" name="image" preview="{{ $book->image ?? '' }}"
                            label="Upload image" />
                    </div>
            </div>
            <x-input-field label="image Alt" name="image_alt" value="{{ $book->image_alt ?? '' }}"
                placeholder="Enter something" />

            @include('admin.partials.category-subcategory-select')

            <x-input-field label="Title" name="title" value="{{ $book->title ?? '' }}"
                placeholder="Enter something" />

                <label class="block mt-4 text-sm">
                    <span class="text-gray-700 dark:text-gray-400">
                        Status
                    </span>
                    <select
                        class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"
                        name="status">
                        <option value="draft" {{ old('status', $book->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $book->status) === 'published' ? 'selected' : '' }}>Published</option>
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
                    <option value="Popular" {{ old('type', $book->type) === 'Popular' ? 'selected' : '' }}>Popular
                    </option>
                    <option value="Latest" {{ old('type', $book->type) === 'Latest' ? 'selected' : '' }}>Latest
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
                    <option value="All" {{ old('region', $book->region) === 'All' ? 'selected' : '' }}>All
                    </option>
                    <option value="North America"
                        {{ old('region', $book->region) === 'North America' ? 'selected' : '' }}>North America
                    </option>
                    <option value="Europe" {{ old('region', $book->region) === 'Europe' ? 'selected' : '' }}>
                        Europe</option>
                    <option value="Asia" {{ old('region', $book->region) === 'Asia' ? 'selected' : '' }}>Asia
                    </option>
                    <option value="Africa" {{ old('region', $book->region) === 'Africa' ? 'selected' : '' }}>
                        Africa</option>
                    <option value="South America"
                        {{ old('region', $book->region) === 'South America' ? 'selected' : '' }}>South America
                    </option>
                </select>
                @error('region')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>

            <x-input-field label="Video Link" name="video_link" value="{{ $book->video_link ?? '' }}"
                placeholder="Enter something" />

            <label class="block mt-4 text-sm">
                <span class="text-gray-700 dark:text-gray-400">Content</span>
                <textarea name="content" rows="3"
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 form-textarea" placeholder="Enter a content">{{ old('content', $book->content) }}</textarea>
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
                    <option value="Free"
                        {{ old('payment_type', $book->payment_type) === 'Free' ? 'selected' : '' }}>Free</option>
                    <option value="Paid"
                        {{ old('payment_type', $book->payment_type) === 'Paid' ? 'selected' : '' }}>Paid</option>
                </select>
                @error('payment_type')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>

            <x-input-field label="Price" name="price" value="{{ $book->price ?? '' }}"
                placeholder="Enter something" />

            <x-input-field label="document_name" name="document_name" value="{{ $book->document_name ?? '' }}"
                placeholder="Enter something" />

            <label class="block mt-4 text-sm">
                <span class="text-gray-700 dark:text-gray-400">Upload Document</span>
                <input type="file" name="document"
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 form-input"
                    accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.ppt,.pptx">
                @if ($book->document)
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Current File: <a
                            href="{{ $book->document }}" target="_blank"
                            class="text-blue-600 dark:text-blue-400">View Document</a></p>
                @endif
            </label>

            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400">Slug</span>
                <input
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    name="slug" value="{{ old('slug', $book->slug) }}" placeholder="slug" />
                @error('slug')
                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                @enderror
            </label>
            <x-input-field label="Meta title" name="meta_title" value="{{ $book->meta_title ?? '' }}"
                placeholder="Enter something" />

            <x-input-field label="Meta description" name="meta_description"
                value="{{ $book->meta_description ?? '' }}" placeholder="Enter something" />

            <x-input-field label="Meta keywords" name="meta_keywords" value="{{ $book->meta_keywords ?? '' }}"
                placeholder="Enter something" />

            <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
                Submit
            </button>
            </form>

        </div>
        </div>
    </main>
@endsection
