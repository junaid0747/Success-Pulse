<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
    <html lang="en">

    @include('layout.partials.nav_frontend')
    <section class=" pt-20 sm:pt-28">
        <main class="bg-gradient-to-r from-[#E8DEF6] to-[#D2F3FC] py-16 relative h-[241px] border rounded-b-2xl ">
            <div class="absolute top-1/2 left-0 transform -translate-x-6 -translate-y-1/2 z-0 hidden md:block">
                <img class="w-[109.29px] h-[120px]" alt="Decorative pink square"
                    src="{{ URL::asset('assets_frontend/assets/contact-us/Rectangle-banner-left-1.png') }}" />
            </div>
            <div
                class="absolute top-1/2 left-0 transform translate-x-2 -translate-y-14 w-[109.29px] h-[120px] z-10 hidden md:block">
                <img class="w-[109.29px] h-[120px]" alt="Decorative blue square"
                    src="{{ URL::asset('assets_frontend/assets/contact-us/Rectangle-banner-left-2.png') }}" />
            </div>

            <div class="container mx-auto text-center">
                <h1 class="text-[45px]/[65.03px] font-bold text-[#060815]">
                    SUPPORT
                </h1>
                <p class="mt-4 text-[20px]/[28.9px] font-normal text-gray-600">
                    Home .
                    <span class="text-red-500">
                       Support
                    </span>
                </p>
            </div>
            <div
                class="absolute top-1/2 right-0 transform -translate-x-1/2 -translate-y-1/2 w-[109.29px] h-[120px] hidden md:block">
                <img alt="Decorative pink square"
                    src="{{ URL::asset('assets_frontend/assets/contact-us/Rectangle-banner-right-1.png') }}" />
            </div>
            <div
                class="absolute top-1/2 right-0 transform translate-x-0 -translate-y-14 w-[109.29px] h-[120px] hidden md:block">
                <img alt="Decorative blue square"
                    src="{{ URL::asset('assets_frontend/assets/contact-us/Rectangle-banner-right-2.png') }}" />
            </div>
        </main>
    </section>
    <div class="container mx-auto px-4 py-16">
        <!-- Contact Us Section -->

        <section class="my-16 gap-8">
            <div class="flex  justify-center items-center  w-full md:pl-16 ">
                <div class="bg-white  rounded-2xl shadow-custom-6 w-full xl:w-[575px] h-auto p-8 xl:p-20">
                    <div class="xl:w-[351px] h-[82px]">
                        <h4 class="text-[30px]/[43.35px] font-medium text-[#000000] mb-4">
                           How Can We Help You!
                        </h4>
                        <p class="text-[20px]/[28.9px] font-normal text-[#505050] mb-4 ">
                            Your Email address will not be published.
                        </p>
                    </div>

                    <form class="mt-16 space-y-10" method="POST" action="{{ route('forum-support-store') }}">
                        @csrf
                        <div class="mb-4 xl:w-[440px]">
                            <input
                                class="w-full px-4 py-2 border-b border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 "
                                placeholder="Your Name" type="text" name="name" value="{{ old('name') }}"
                                required />
                            @error('name')
                                <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4 flex flex-col sm:flex-row justify-between space-y-10  sm:space-y-0 sm:space-x-10">
                            <div>
                                <input
                                    class="w-full xl:w-[200px] px-4 py-2 border-b border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                                    placeholder="Email" type="email" name="email" value="{{ old('email') }}"
                                    required />
                                @error('email')
                                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                                @enderror

                            </div>

                            <div>
                                <input
                                    class="w-full xl:w-[200px] px-4 py-2 border-b border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                                    placeholder="Phone" type="text" name="phone" value="{{ old('phone') }}"
                                    required />
                                @error('phone')
                                    <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                        <div class="mb-4 xl:w-[440px]">
                            <input
                                class="w-full px-4 py-2 border-b border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 "
                                placeholder="Your Issue Title" type="text" name="issue_title" value="{{ old('issue_title') }}"
                                required />
                            @error('issue_title')
                                <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <textarea
                                class="xl:w-[440px] xl:h-[109px] px-4 py-2 border-b border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                                placeholder="Your Issue Detail" name="issue_detail" value="{{ old('issue_detail') }}" required></textarea>
                            @error('issue_detail')
                                <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex justify-end">
                            <button
                                class="bg-red-500 hover:bg-red-600 focus:ring-2 focus:ring-red-400 text-white px-4 py-2 rounded-full w-[193px] h-[56px]"
                                type="submit">
                                Send Request
                            </button>

                        </div>

                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
