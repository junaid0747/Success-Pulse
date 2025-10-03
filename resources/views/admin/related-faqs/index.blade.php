<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout_admin')
@section('content')
    <main class="h-full pb-16 overflow-y-auto">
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
                    {{-- <li class="mr-2">
                        <button id="tab-five"
                            class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:border-gray-300 hover:text-gray-600  dark:text-white dark:hover:text-gray-300"
                            data-tab-target="five" style="color: rgb(19, 99, 173)">
                            Courses
                        </button>
                    </li> --}}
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

            @include('admin.related-faqs.related-faqs-type-tabs.interviews')
            @include('admin.related-faqs.related-faqs-type-tabs.success-stories')
            @include('admin.related-faqs.related-faqs-type-tabs.business-ideas')
            @include('admin.related-faqs.related-faqs-type-tabs.business-news')

            @include('admin.related-faqs.related-faqs-type-tabs.blogs')
            {{-- @include('admin.related-faqs.related-faqs-type-tabs.courses') --}}
            @include('admin.related-faqs.related-faqs-type-tabs.resources')
            @include('admin.related-faqs.related-faqs-type-tabs.book')



        </div>


    </main>
@endsection
