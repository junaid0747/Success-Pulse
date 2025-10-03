<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout_admin')
@section('content')
    <main class="h-full pb-16 overflow-y-auto">
        <div class="container px-6 mx-auto grid">
            <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
                Setting
            </h2>

            <!-- Tabs -->
            <div class="mb-8 border-b border-gray-200 dark:border-gray-700">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="tabs" role="tablist">
                    <li class="mr-2">
                        <button id="tab-landing-page"
                            class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:border-gray-300 hover:text-gray-600  dark:text-white dark:hover:text-gray-300"
                            data-tab-target="landing-page">
                            Interviews Page Setting
                        </button>
                    </li>
                    {{-- <li class="mr-2">
                        <button id="tab-service-page"
                            class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:border-gray-300 hover:text-gray-600  dark:text-white dark:hover:text-gray-300"
                            data-tab-target="service-page">
                            Service Page
                        </button>
                    </li>
                    <li class="mr-2">
                        <button id="tab-industries-page"
                            class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:border-gray-300 hover:text-gray-600  dark:text-white dark:hover:text-gray-300"
                            data-tab-target="industries-page">
                            Industries Page
                        </button>
                    </li>

                    <li class="mr-2">
                        <button id="tab-case-studies-page"
                            class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:border-gray-300 hover:text-gray-600  dark:text-white dark:hover:text-gray-300"
                            data-tab-target="case-studies-page">
                            Case Studies Page
                        </button>
                    </li>
                    <li class="mr-2">
                        <button id="tab-about-us-page"
                            class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:border-gray-300 hover:text-gray-600  dark:text-white dark:hover:text-gray-300"
                            data-tab-target="about-us-page">
                            About Us Page
                        </button>
                    </li> --}}
                </ul>
            </div>

            @include('admin.setting.interviews-page-setting')
            {{-- @include('admin.setting.service-page-content')
            @include('admin.setting.industries-page-content')
            @include('admin.setting.case-studies-page-content')
            @include('admin.setting.about-us-page-content') --}}



        </div>
    </main>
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
