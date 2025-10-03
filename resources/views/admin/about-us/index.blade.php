<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout_admin')
@section('content')
    <main class="h-full pb-16 overflow-y-auto">
        <div class="container px-6 mx-auto grid">
            <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
              About Us
            </h2>
            <!-- General elements -->
            <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
                Create
            </h4>
            <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <form action="{{ route('admin.about.us.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="flex items-center justify-between w-full mt-4">
                            <x-file-upload id="dropzone-image" name="image"
                            preview="{{ $aboutUs->image ?? '' }}" label="Upload image" />
                    </div>

                    <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
                     <label class="block text-sm flex-1 p-3">
                        <span class="text-white dark:text-gray-400">About Us</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="about_us"  value="{{ old('about_us', $aboutUs->about_us ?? '') }}"  placeholder="Enter Something" />
                        @error('about_us')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                     <label class="block text-sm flex-1 p-3">
                        <span class="text-white dark:text-gray-400">Mission mission</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="mission_vision"  value="{{ old('mission_vision', $aboutUs->mission_vision ?? '') }}" placeholder="Enter Something" />
                        @error('mission_vision')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    </div>
                    <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
                     <label class="block text-sm flex-1 p-3">
                        <span class="text-white dark:text-gray-400">Mission One</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="mission_one"  value="{{ old('mission_one', $aboutUs->mission_one ?? '') }}"  placeholder="Enter Something" />
                        @error('mission_one')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="block text-sm flex-1 p-3">
                        <span class="text-white dark:text-gray-400">Mission Two</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="mission_two"  value="{{ old('mission_two', $aboutUs->mission_two ?? '') }}" placeholder="Enter Something" />
                        @error('mission_two')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    </div>
                    <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
                        <label class="block text-sm flex-1 p-3">
                            <span class="text-white dark:text-gray-400">Mission Three</span>
                            <input
                                class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                                name="mission_three"  value="{{ old('mission_three', $aboutUs->mission_three ?? '') }}" placeholder="Enter Something" />
                            @error('mission_three')
                                <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                            @enderror
                        </label>
                     <label class="block text-sm flex-1 p-3">
                        <span class="text-white dark:text-gray-400">Video link</span>
                        <input
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="video_link"  value="{{ old('video_link', $aboutUs->video_link ?? '') }}" placeholder="Enter Something" />
                        @error('video_link')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    </div>

                    <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
                        Submit
                    </button>
                </form>
            </div>
        </div>
    </main>
@endsection
