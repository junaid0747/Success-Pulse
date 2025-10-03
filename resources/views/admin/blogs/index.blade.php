<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout_admin')
@section('content')
    <main class="h-full pb-16 overflow-y-auto">
        <div class="container grid px-6 mx-auto">
            <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
                Tables
            </h2>
            <!-- CTA -->
            <a class="flex items-center justify-between p-4 mb-8 text-sm font-semibold text-purple-100 bg-black rounded-lg shadow-md focus:outline-none focus:shadow-outline-purple"
                href="{{ route('admin.blogs.create') }}">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                        </path>
                    </svg>
                    <span>Blogs</span>
                </div>
                <button
                    class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    Create
                </button>
            </a>

            <!-- With actions -->
            <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
                Table with actions
            </h4>

            <div class="mb-4">
                <input type="text" id="searchInput" placeholder="Search..." data-search
                    data-url="/admin/blogs/index" data-table="#tableBody"
                    class="w-full px-4 py-2 border rounded-lg dark:bg-gray-800 dark:text-gray-300">
            </div>

            <div class="w-full overflow-hidden rounded-lg shadow-xs">
                <div class="w-full overflow-x-auto">
                    <table class="w-full whitespace-no-wrap">
                        <thead>
                            <tr
                                class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                                <th class="px-4 py-3">Image</th>

                                <th class="px-4 py-3">User Type</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Title</th>
                                <th class="px-4 py-3">Views</th>
                                <th class="px-4 py-3">Likes</th>

                                <th class="px-4 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody  class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                            @foreach ($data as $blog)
                                <tr class="text-gray-700 dark:text-gray-400">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center text-sm">
                                            <!-- Avatar with inset shadow -->
                                            <div class="relative hidden w-8 h-8 mr-3 rounded-full md:block">
                                                <img class="object-cover w-full h-full rounded-full"
                                                    src="{{ $blog->image ?? URL::asset('https://images.unsplash.com/flagged/photo-1570612861542-284f4c12e75f?ixlib=rb-1.2.1&q=80&fm=jpg&crop=entropy&cs=tinysrgb&w=200&fit=max&ixid=eyJhcHBfaWQiOjE3Nzg0fQ') }}"
                                                    alt="" loading="lazy" />
                                                <div class="absolute inset-0 rounded-full shadow-inner" aria-hidden="true">
                                                </div>
                                            </div>

                                        </div>
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        @if ($blog->user->role == 'user')
                                            User
                                        @elseif ($blog->user->role == 'admin')
                                            Admin
                                        @else
                                            Super Admin
                                        @endif

                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        {{ $blog->status ?? '' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm">

                                        {!! \Illuminate\Support\Str::words($blog->title ?? '', 10, '...') !!}
                                    </td>


                                    <td class="px-4 py-3 text-sm line-clamp-3">
                                        {{ $blog->views ?? '' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm line-clamp-3">
                                        {{ $blog->likes ?? '' }}
                                    </td>
                                    <td class="px-4 py-3">

                                        <div class="flex items-center space-x-4 text-sm">
                                            @if (auth()->user()->can('edit_blogs'))
                                                <a href="{{ route('admin.blogs.edit', $blog->id) }}"
                                                    class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray">
                                                    <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                                        viewBox="0 0 20 20">
                                                        <path
                                                            d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                        </path>
                                                    </svg>
                                                </a>
                                            @endif
                                            <!-- Delete Button -->
                                            @if (auth()->user()->can('delete_blogs'))
                                            <a href="#" onclick="confirmDelete(event, '{{ url('admin/blogs/delete') }}', '{{ $blog->id }}')" class="text-red-600">
                                                🗑️
                                            </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
                {{ $data->links('pagination::admindash-pagination') }}
            </div>
        </div>
        <div class="container grid px-6 mx-auto mt-4">
            <div class="mb-8 border-b border-gray-200 dark:border-gray-700">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="tabs" role="tablist">
                    <li class="mr-2">
                        <button id="tab-one"
                            class="inline-block p-4 border-b-2 border-orange-600 rounded-t-lg hover:border-gray-300 hover:text-gray-600  dark:text-white dark:hover:text-gray-300"
                            data-tab-target="one" style="color: rgb(199, 22, 22)">
                            Interviews

                        </button>
                    </li>
                    <li class="mr-2">
                        <button id="tab-two"
                            class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:border-gray-300 hover:text-gray-600  dark:text-white dark:hover:text-gray-300"
                            data-tab-target="two" style="color: rgb(219, 206, 24)">
                            Success Stories
                        </button>
                    </li>
                    <li class="mr-2">
                        <button id="tab-three"
                            class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:border-gray-300 hover:text-gray-600  dark:text-white dark:hover:text-gray-300"
                            data-tab-target="three" style="color: rgb(22, 197, 60)">
                            Business Ideas
                        </button>
                    </li>

                    <li class="mr-2">
                        <button id="tab-four"
                            class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:border-gray-300 hover:text-gray-600  dark:text-white dark:hover:text-gray-300"
                            data-tab-target="four" style="color: rgb(22, 199, 199)">
                           Blogs
                        </button>
                    </li>
                    <li class="mr-2">
                        <button id="tab-five"
                            class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:border-gray-300 hover:text-gray-600  dark:text-white dark:hover:text-gray-300"
                            data-tab-target="five" style="color: rgb(19, 99, 173)">
                            Courses
                        </button>
                    </li>
                    <li class="mr-2">
                        <button id="tab-seven"
                            class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:border-gray-300 hover:text-gray-600  dark:text-white dark:hover:text-gray-300"
                            data-tab-target="seven" style="color: rgb(120, 37, 214)">
                            Business News
                        </button>
                    </li>
                    <li class="mr-2">
                        <button id="tab-eight"
                            class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:border-gray-300 hover:text-gray-600  dark:text-white dark:hover:text-gray-300"
                            data-tab-target="eight" style="color: rgb(214, 37, 120)">
                           Resources
                        </button>
                    </li>
                    <li class="mr-2">
                        <button id="tab-nine"
                            class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:border-gray-300 hover:text-gray-600  dark:text-white dark:hover:text-gray-300"
                            data-tab-target="nine" style="color: rgb(214, 37, 120)">
                           Books
                        </button>
                    </li>
                </ul>
            </div>

            @include('admin.relatedItems.interviews')
            @include('admin.relatedItems.success-stories')
            @include('admin.relatedItems.business-ideas')
            @include('admin.relatedItems.business-news')
            @include('admin.relatedItems.blogs')
            @include('admin.relatedItems.courses')
            @include('admin.relatedItems.resources')
            @include('admin.relatedItems.book')


        </div>
    </main>


    {{--
    <script>
        document.getElementById('parentSelect').addEventListener('change', function() {
            let parentId = this.value;
            let form = document.getElementById('relateForm');
            if (parentId) {
                form.action = "/admin/relate-items";
            }
        });
    </script> --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('[data-tab-target]');
            const tabContents = document.querySelectorAll('.tab-pane');

            tabButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    // Remove active class from all buttons and hide all tab contents
                    tabButtons.forEach((btn) => btn.classList.remove('border-gray-300',
                        'text-gray-600'));
                    tabContents.forEach((content) => content.classList.add('hidden'));

                    // Add active class to the clicked button and show the corresponding tab content
                    const target = document.getElementById(button.dataset.tabTarget);
                    button.classList.add('border-gray-300', 'text-gray-600');
                    target.classList.remove('hidden');
                });
            });
        });
    </script>
@endsection
