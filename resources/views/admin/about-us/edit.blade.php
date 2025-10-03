<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout_admin')
@section('content')
    <main class="h-full pb-16 overflow-y-auto">
        <div class="container px-6 mx-auto grid">
            <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
                Mission Vision
            </h2>
            <!-- General elements -->
            <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
                Create
            </h4>
            <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <form action="{{ route('admin.mission.vision.update', $misionVision->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <!-- Use PUT for updating -->

                    <!-- Additional Fields -->
                    <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
                   <label class="block text-sm flex-1 p-3">
                        <span class="text-gray-700 dark:text-gray-400">Mission</span>
                        <input class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="mission" value="{{ old('mission', $misionVision->mission) }}" placeholder="Mission" />
                        @error('mission')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                   <label class="block text-sm flex-1 p-3">
                        <span class="text-gray-700 dark:text-gray-400">Vision</span>
                        <input class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="vision" value="{{ old('vision', $misionVision->vision) }}" placeholder="Vision" />
                        @error('vision')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    </div>
                    <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
                   <label class="block text-sm flex-1 p-3">
                        <span class="text-gray-700 dark:text-gray-400">Core Values</span>
                        <input class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="core_values" value="{{ old('core_values', $misionVision->core_values) }}" placeholder="Core Values" />
                        @error('core_values')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                   <label class="block text-sm flex-1 p-3">
                        <span class="text-gray-700 dark:text-gray-400">Future Recommendations</span>
                        <input class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="future_recomendations" value="{{ old('future_recomendations', $misionVision->future_recomendations) }}" placeholder="Future Recommendations" />
                        @error('future_recomendations')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    </div>
                    <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
                   <label class="block text-sm flex-1 p-3">
                        <span class="text-gray-700 dark:text-gray-400">Integrity</span>
                        <input class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="integrity" value="{{ old('integrity', $misionVision->integrity) }}" placeholder="Integrity" />
                        @error('integrity')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                   <label class="block text-sm flex-1 p-3">
                        <span class="text-gray-700 dark:text-gray-400">Innovation</span>
                        <input class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="innovation" value="{{ old('innovation', $misionVision->innovation) }}" placeholder="Innovation" />
                        @error('innovation')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    </div>
                    <div class="flex flex-row px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 gap-4">
                   <label class="block text-sm flex-1 p-3">
                        <span class="text-gray-700 dark:text-gray-400">Collaboration</span>
                        <input class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="collaboration" value="{{ old('collaboration', $misionVision->collaboration) }}" placeholder="collaboration" />
                        @error('collaboration')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                   <label class="block text-sm flex-1 p-3">
                        <span class="text-gray-700 dark:text-gray-400">Excellence</span>
                        <input class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            name="excellence" value="{{ old('excellence', $misionVision->excellence) }}" placeholder="excellence" />
                        @error('excellence')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>
                    </div>
                    <button type="submit" class="mt-6 px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700">
                        Update
                    </button>
                </form>
            </div>
        </div>
    </main>
@endsection
