<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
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
                    TERMS AND CONDITIONS
                </h1>
                <p class="mt-4 text-[20px]/[28.9px] font-normal text-gray-600">
                    Home .
                    <span class="text-red-500">
                        Terms and Conditions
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
    <div class="container mx-auto px-6 mt-4">
        <nav class="flex text-gray-600 text-sm" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2">
                <li>
                    <a href="{{ url('/') }}" class="text-gray-500 hover:text-red-500">
                        Home
                    </a>
                </li>
                <li>
                    <svg class="w-4 h-4 text-gray-400 mx-2" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                    </svg>
                </li>

                    <li class="text-red-500">
                       Terms And Conditions
                    </li>

            </ol>
        </nav>
    </div>

    <div class="bg-white text-gray-800">
        <div class="container mx-auto px-4 py-8">
            <div class="flex flex-col-reverse lg:flex-row-reverse -mx-4 mt-8 gap-12 lg:gap-4">
                <div class="lg:w-full xl:w-full  px-4 animate-from-right ">
                    <h1 class="heading-1-color text-2xl font-semibold ">
                        {{ $termAndCondition->term_and_condition_heading_one ?? '' }}
                    </h1>

                    <p class="mt-8">
                        {!! $termAndCondition->term_and_condition_description_one ?? '' !!}
                    </p>


                </div>

            </div>
        </div>
    </div>
@endsection
