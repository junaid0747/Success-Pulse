<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<style>
    @font-face {
        font-family: 'Jost';
        src: url('/assets_frontend/fonts/Jost/Jost-VariableFont_wght.ttf') format('truetype');
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: 'Jost';
    }

    .main-section-bg {
        background-image: url('./assets_frontend/assets/Subtract.png');
        background-position-y: bottom;
    }

    .key-card-heading {
        font-family: 'Jost' !important;
        font-weight: 500;
        font-size: 22px;
        line-height: 31.79px;
    }

    .industries-heading-two {
        font-family: 'Jost' !important;
        font-weight: 500;
        font-size: 42px;
        line-height: 55px;
    }

    .feature-courses-bg {
        background-image: url('./assets_frontend/assets/Rectangle\ 32.png');
    }

    .custom-paragraph {
        font-family: 'Jost' !important;
        font-weight: 400;
        font-size: 22px;
        line-height: 30px;
        text-align: center;
    }

    /* testimonial */

    .testimonial-card {
        min-width: 300px;
        max-width: 300px;
    }

    /* join our community */

    .join-our-community-bg {
        background-image: url('./assets_frontend/assets/Group\ 28.png');
    }

    .shadow-custom {
        box-shadow: 0px 15px 50px 0px #070B6A26;
    }

    .shadow-custom-2 {
        box-shadow: 0px 3px 30px 5px #1d1d1e42;
    }

    .shadow-custom-3 {
        box-shadow: 0px 10px 40px 0px #00000033;
    }

    .shadow-custom-4 {
        box-shadow: 0px 20px 55px 0px #082D751A;

    }

    .shadow-custom-5 {
        box-shadow: 5px 5px 10px 0px #0000001A;


    }

    .shadow-custom-6 {
        box-shadow: 0px 25px 54px 0px #03155340;

    }


    .heading-1-color {
        color: #F46137;
    }

    .text-color-one {
        color: rgb(231, 63, 21);
    }

    .orange-bg {
        background-color: #F46137;
    }

    .batton-one {
        background: linear-gradient(to right, #FB5850, #E22D38);
    }

    /* animation */
    .animate {
        opacity: 0;
        transform: translateY(100px);
        transition: opacity 2.0s ease-out, transform 2.0s ease-out;
    }

    .animate.visible {
        opacity: 4;
        transform: translateY(0);
    }

    .animate-2 {
        opacity: 0;
        transition: opacity 5.0s ease-out, transform 2.5s ease-out;
    }

    .animate-2.visible {
        opacity: 1;
        transform: scale(1);

    }

    .animate-from-left {
        opacity: 0;
        transform: translateX(-100px);
        transition: opacity 2.0s ease-out, transform 2.0s ease-out;
    }

    .animate-from-left.visible {
        opacity: 4;
        transform: translateX(0);
    }

    @keyframes blink {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0;
        }
    }

    .animate-blink {
        animation: blink 1s infinite;
    }

    /* service page */
    .our-success-story {
        background-image: url('assets/services/card-bg-image.png');
    }

    .border-gradient-color {
        border-bottom: 3px solid;
        /* Set the border thickness */
        border-image-source: linear-gradient(90deg, #FB5850 0%, #FEC345 100%);
        border-image-slice: 1;
        /* Ensure the gradient is applied fully */
    }


    .slick-prev:before,
    .slick-next:before {
        color: orange;
    }

    .slick-dots {
        bottom: 0px !important;
    }

    .slick-dots li button:before {
        font-size: 16px;
        color: #F46137;
        /* Sets the color for inactive dots */
    }

    /* Change active dot color to orange */
    .slick-dots li.slick-active button:before {
        font-size: 16px;
        color: #F46137;
        /* Sets the color for the active dot */
    }

    #description_one h1,
    #description_two h1,
    #description_one h2,
    #description_two h2,
    #description_one h3,
    #description_two h3 {
        font-family: 'Jost', sans-serif;
        font-weight: 600;
        font-size: 22px;
        line-height: 31.79px;
        letter-spacing: 0%;
        color: #060815;
    }

    #description_one p,
    #description_two p {
        font-family: "Jost", sans-serif;
        font-weight: 400;
        font-size: 20px;
        line-height: 28.9px;
        letter-spacing: 0%;
        color: #150C28;
    }


    @media (min-width: 1200px) {
        .line-height {
            line-height: 65px !important;
        }

        .key-service-card {
            width: 414px;
            height: 213px;
            border-radius: 10px;
            border: 1px;
        }

        .industries-card {
            width: 235px;
            height: 259px;

        }

        .courses-card {
            width: 330px;
            height: 341px;

        }

        .case-studies-card {
            width: 338px;
            height: 450px;
            border: 1px;

        }

        .blog-card {
            width: 395px;
            height: 398px;
            border-radius: 5px;
        }
    }

    @media (max-width: 768px) {
        .main-section-bg {
            background-image: none;
            background-color: #172056;
        }

        /* BG images */
        .key-services-bg-image {
            display: none;
        }

        .feature-courses-bg {
            background-image: url('./assets_frontend/assets/feature-courses-mobile-bg.png');

        }

        .join-our-community-bg {
            background-image: none;
        }

        /* service page */
        .our-success-story {
            background-image: none;
        }

        .visible-mobile {
            display: block !important;
        }

        .invisible-mobile {
            display: none !important;
        }

        .line-height {
            line-height: 45px !important;
        }

        .key-service-card {
            width: 100%;
            height: 242px;
            border-radius: 10px;
            border: 1px;
        }

        .industries-card {
            width: 165.94px;
            height: 182.89px;

        }

        .courses-card {
            width: 100%;
            height: 341px;

        }

        .case-studies-card {
            width: 100%;
            height: 450px;

        }

        .blog-card {
            width: 100%;
            height: 358px;
            border-radius: 5px;
        }

        .industries-heading-two {
            font-family: 'Jost' !important;
            font-weight: 600;
            font-size: 25px;
            line-height: 36.13px;
        }

    }

    /* Hidden by default on larger screens */
    @media (min-width: 769px) {
        .visible-mobile {
            display: none !important;
        }

        .invisible-mobile {
            display: block !important;
        }

    }
</style>

<section class="bg-purple-100 py-8 sm:pt-28">
    <div class="container mx-auto  gap-8 px-4 flex flex-col lg:flex-row my-28 sm:my-8">
        <div class="p-8 bg-blue-900 text-white lg:w-2/3 rounded-2xl">
            <div class="text-sm my-8">
                <a href="#" class="text-yellow-400">Home</a>
                <span class="mx-2">›</span>
                <a href="#" class="text-yellow-400">Psychology</a>
                <span class="mx-2">›</span>
                <a href="#" class="text-white-200">{{ $course->heading ?? 'Level 5 Diploma in Psychology' }}</a>
            </div>
            <h1 class="text-[40px] font-bold mb-4">{{ $course->heading ?? 'Level 5 Diploma in Psychology' }}</h1>
            <p class="text-lg text-white mb-6">Earn a Certificate in Risk Management for a resilient future.</p>
            <div class="flex items-center mb-6">
                <span class="text-yellow-400 text-lg font-bold mr-2">{{ $course->rating ?? '0' }}</span>
                <span class="text-yellow-400 text-lg">★★★★★</span>
                <span class="ml-4 text-gray-300"><i class="fa fa-users mx-2"></i>{{ $course->enrolled ?? '0' }}
                    Students</span>
            </div>
            <div
                class="flex flex-row justify-between items-center  text-sm text-center bg-white w-full sm:w-[80%] rounded-2xl shadow-md overflow-hidden p-4">
                <div class="bg-white text-gray-600 p-2 w-1/4 border-r border-gray-300">
                    <p class="">Duration</p>
                    <p class="font-bold">{{ $course->duration ?? '450' }} Hours</p>
                </div>
                <div class="bg-white text-gray-600 p-2 w-1/4 border-r border-gray-300">
                    <p class="">Study</p>
                    <p class="font-bold">{{ $course->study ?? 'Online' }}</p>
                </div>
                <div class="bg-white text-gray-600 p-2 w-1/4 border-r border-gray-300">
                    <p class="">Requirements</p>
                    <p class="font-bold">{{ $course->requirements ?? 'No Requirements' }}</p>
                </div>
                <div class="bg-white text-gray-600 p-2 w-1/4">
                    <p class="">Certificate</p>
                    <p class="font-bold">{{ $course->certificate ?? 'On Completion' }}</p>
                </div>
            </div>

        </div>

        <!-- Right Section -->
        <div class="p-8 lg:w-1/3 bg-white rounded-2xl shadow-2xl">
            <p class="text-lg text-orange-600">Full cource</p>

            <div class="relative flex items-center gap-2">
                @if ($course->tag == 'Free')
                    <span class="text-red-500 text-3xl font-bold">Free</span>

                    <span class="text-white bg-yellow-400 font-bold px-2 py-1 text-sm absolute right-0">Free</span>
                @else
                    <span class="text-red-500 text-3xl font-bold">£{{ $course->discount_price ?? '249' }}</span>
                    <span class="text-gray-400 line-through text-lg">£{{ $course->price ?? '500' }}</span>
                    <span
                        class="text-white bg-yellow-400 font-bold px-2 py-1 text-sm absolute right-0">{{ $course->tag ?? '50% OFF' }}</span>
                @endif

            </div>


            <div class="text-yellow-400 text-sm mt-2 mb-6">4.9 ★★★★★ (151 reviews)</div>
            <a href="{{ $course->redirect_url ?: '#' }}" target="{{ $course->redirect_url ? '_blank' : '_self' }}"
                rel="noopener noreferrer">
                <button
                    class="bg-blue-900 text-white font-bold py-3 px-6 rounded-full w-full hover:bg-blue-800 transition duration-300">
                    Join this Course
                </button>
            </a>


            <p class="text-gray-500 text-sm mt-4">30-Days money-back guarantee</p>
            <div class="mt-6">
                <h2 class="font-bold mb-4">Course Includes:</h2>
                <ul class="space-y-2">
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-blue-900 mr-2" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24">
                            <path d="M12 2a10 10 0 11-10 10A10 10 0 0112 2zm1 13H9v2h4zm0-8H9v6h4z"></path>
                        </svg>
                        {{ $course->study ?? 'Online' }} Study Mode
                    </li>
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-blue-900 mr-2" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24">
                            <path d="M12 2a10 10 0 11-10 10A10 10 0 0112 2zm1 13H9v2h4zm0-8H9v6h4z"></path>
                        </svg>
                        {{ $course->duration ?? '450' }} Hours Duration
                    </li>
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-blue-900 mr-2" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24">
                            <path d="M12 2a10 10 0 11-10 10A10 10 0 0112 2zm1 13H9v2h4zm0-8H9v6h4z"></path>
                        </svg>
                        {{ $course->requirements ?? 'Study at your own Pace' }}
                    </li>
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-blue-900 mr-2" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24">
                            <path d="M12 2a10 10 0 11-10 10A10 10 0 0112 2zm1 13H9v2h4zm0-8H9v6h4z"></path>
                        </svg>
                        {{ $course->certificate ?? 'Completion Certificate' }} Certificate
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>
   <!-- Breadcrumbs Section -->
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
            <li>
                <a href="{{ route('courses') }}" class="text-gray-500 hover:text-red-500">
                    Courses
                </a>
            </li>

                <li>
                    <svg class="w-4 h-4 text-gray-400 mx-2" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                    </svg>
                </li>
                <li class="text-red-500">
                   Course Detail
                </li>

        </ol>
    </nav>
</div>
<section class=" sm:p-6">
    <div class="container mx-auto  gap-8 px-4 flex flex-col-reverse lg:flex-row">
        <!-- Left Content -->
        <div class=" sm:p-6 rounded-lg  lg:w-2/3">
            <nav class="sm:flex grid grid-cols-1 md:text-lg font-bold mb-4">
                <button class="tab-btn text-orange-500 focus:outline-none" data-tab="overview">
                    Overview
                </button>
                <span class="mx-3 text-gray-400">|</span>
                <button class="tab-btn text-gray-500 hover:text-orange-500 focus:outline-none" data-tab="syllabus">
                    Syllabus
                </button>
                <span class="mx-3 text-gray-400">|</span>
                <button class="tab-btn text-gray-500 hover:text-orange-500 focus:outline-none"
                    data-tab="certifications">
                    Certifications
                </button>
                <span class="mx-3 text-gray-400">|</span>
                <button class="tab-btn text-gray-500 hover:text-orange-500 focus:outline-none" data-tab="stories">
                    Learner Stories
                </button>
                <span class="mx-3 text-gray-400">|</span>
                <button class="tab-btn text-gray-500 hover:text-orange-500 focus:outline-none" data-tab="faqs">
                    FAQs
                </button>
            </nav>

            <div id="overview" class="tab-content">
                <p class="text-gray-600 text-lg">
                    This outstanding Certificate in Risk Management (CRM) has been
                    created for those looking to explore the basics of professional risk
                    management. The course is packed with essential industry insights and
                    explores the role risk management plays in public and private sectors
                    alike.
                </p>
            </div>

            <div id="syllabus" class="tab-content hidden">
                <h2 class="text-xl font-bold text-gray-700">Syllabus</h2>


                <p class="text-gray-600 mt-2">{{ collect($course->courseSyllabus)->count() ?: 9 }} Modules (2
                    Optional),
                    {{ $course->duration ?? '450' }} hours</p>
                <!-- Modules -->
                <div class="mt-6 space-y-4">
                    <!-- Module 1 -->
                    <div class="bg-gray-50 p-4 rounded-lg shadow-md">
                        <h3 class="text-lg font-bold">Module 1: Introduction to Risk Management</h3>
                        <p class="text-sm text-gray-600 mt-2">
                            Gain foundational insights into risk management concepts and applications.
                        </p>
                    </div>
                    <!-- More modules -->
                </div>
            </div>

            <div id="certifications" class="tab-content hidden">
                <h2 class="text-xl font-bold text-gray-700">Certifications</h2>
                <p class="text-gray-600">
                    Certifications provide a strong boost to your professional career by
                    validating your expertise in the field.
                </p>
            </div>

            <div id="stories" class="tab-content hidden">
                <h2 class="text-xl font-bold text-gray-700">Learner Stories</h2>
                <p class="text-gray-600">Read inspiring stories from successful learners.</p>
            </div>

            <div id="faqs" class="tab-content hidden">
                <h2 class="text-xl font-bold text-gray-700">FAQs</h2>
                <p class="text-gray-600">Find answers to commonly asked questions here.</p>
            </div>

            <div class="flex items-center justify-center space-x-4 mt-6">
                <span class="w-20 bg-orange-300 h-[4px]"></span>
                <h2 class="text-xl font-bold text-gray-700 text-center">
                    Key Concepts
                </h2>
                <span class="w-20 bg-orange-300 h-[4px]"></span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4 justify-items-center">
                @foreach ($course->courseKeyConcepts as $courseKeyConcept)
                    <div class="flex items-center text-end">
                        <span class="text-orange-500 mr-2">✔</span>
                        {{ $courseKeyConcept->title ?? 'Fully Endorsed Course' }}
                    </div>
                @endforeach
            </div>

            <h2 class="text-normal font-bold text-gray-700 mt-8">How will You Study?</h2>
            <p>The Diploma in Psychology Level 5 offers the flexibility of online PSYD programs, allowing</p>
            <button class="text-orange-500 font-bold mt-4">Show More</button>


            <div class="flex items-center justify-center space-x-4 mt-6">
                <span class="w-20 bg-orange-300 h-[4px]"></span>
                <h2 class="text-xl font-bold text-gray-700 text-center">
                    Who Should Learn This Course
                </h2>
                <span class="w-20 bg-orange-300 h-[4px]"></span>
            </div>
            <div class="flex flex-col sm:flex-row mt-4 gap-6 sm:gap-2 space-x-2 text-center justify-center text-sm">
                <span class="bg-gray-200 text-gray-600 px-4 py-2 rounded-full">Recent Graduates</span>
                <span class="bg-gray-200 text-gray-600 px-4 py-2 rounded-full">Risk Managers</span>
                <span class="bg-gray-200 text-gray-600 px-4 py-2 rounded-full">Passionate Risk Management
                    Students</span>
            </div>


            <div class="flex flex-col items-center justify-center space-x-4 mt-20">
                <h2 class="text-xl font-bold text-gray-700 text-center">
                    Syllabus
                </h2>
                <p class="text-gray-600 mt-2">{{ collect($course->courseSyllabus)->count() ?: 9 }} Modules (2
                    Optional),
                    {{ $course->duration ?? '450' }} hours</p>
            </div>
            @foreach ($course->courseSyllabus as $index => $syllabus)
            <div class="mt-6 space-y-4">
                <!-- Module -->
                <div class="bg-white p-6 rounded-lg shadow-md w-full mx-auto">
                    <div class="flex flex-row justify-between border-b pb-6">
                        <!-- Orange block with hours -->
                        <div class="w-20">
                            <span class="bg-orange-500 text-white text-lg px-4 py-2 rounded flex flex-col items-center h-20">
                                <span class="text-2xl font-bold">{{ $syllabus->hours ?? '32' }}</span>
                                <span class="text-2xl">hrs</span>
                            </span>
                        </div>

                        <!-- Module and description -->
                        <div class="ml-4">
                            <span class="bg-blue-500 text-white text-xs px-3 py-1 rounded">
                                {{ $syllabus->module ?? 'Module 5' }}
                            </span>
                            <h3 class="text-lg font-bold mt-4">{{ $syllabus->title ?? 'Abnormal Psychology' }}</h3>
                            <p class="text-sm text-gray-600 mt-2">
                                {{ $syllabus->description_one ?? 'Navigate the complexities of abnormal behavior...' }}
                            </p>
                        </div>
                    </div>

                    <!-- Details Section (Unique ID) -->
                    <div id="details-{{ $index }}" class="hidden mt-4 text-sm text-gray-700">
                        <p>Here are the details of the course. Learn more about psychological disorders and their treatments.</p>
                    </div>

                    <!-- Toggle Button -->
                    <button onclick="toggleDetails({{ $index }})"
                        class="text-orange-500 font-bold mt-4 focus:outline-none">
                        + Show Details
                    </button>
                </div>
            </div>
           @endforeach


        </div>
        <!-- Right Sidebar -->
        <div class="bg-white rounded-lg shadow-lg  border border-gray-300 w-full lg:w-1/3 md:h-[1000px]">
            <!-- Heading Section -->
            <h2 class="text-lg font-bold text-white bg-orange-500 p-4 rounded-t-lg">
                Key Aspects of Course
            </h2>

            <!-- List Section -->
            <div class="text-center border-b border-gray-300">
                <ul class="">
                    @foreach ($course->courseKeyAspects as $keyAspects)
                        <li class="flex items-center border border-gray-300  p-4">
                            <span class="text-orange-500 mr-2"><i class=""><img
                                        src="{{ $keyAspects->logo ?? URL::asset('assets_frontend/assets/Icon.png') }}"
                                        class="w-8 h-8" alt="{{ $keyAspects->logo_alt ?? '' }}"></i></span>
                            {{ $keyAspects->title ?? ' Level 5 Diploma' }}
                        </li>
                    @endforeach


                </ul>
            </div>

            <!-- Price Section -->
            <div class="mt-6 p-4 border-gray-300 justify-between">
                <span class="text-white bg-orange-500 font-bold px-2 py-1 rounded-full text-sm ml-2">
                    SPECIAL OFFER
                </span>
                @if ($course->tag == 'Free')
                    <span class="text-black font-bold text-2xl ml-2">Free</span>
                @else
                    <span class="text-black font-bold text-2xl ml-2">£{{ $course->discount_price ?? '249' }}</span>
                    <span class="text-gray-500 line-through">£{{ $course->price ?? '500' }}</span>
                @endif

            </div>

            <div class="mt-4 flex justify-center space-x-4 p-4 border-gray-300">
                <img src="{{ URL::asset('assets_frontend/assets/VISA-logo.png') }}" alt="Visa" class="h-8">
                <img src="{{ URL::asset('assets_frontend/assets/master-card-logo.jpg') }}" alt="MasterCard"
                    class="h-8">
                <img src="{{ URL::asset('assets_frontend/assets/paypal-logo.jpg') }}" alt="PayPal" class="h-8">
                <img src="{{ URL::asset('assets_frontend/assets/amazon-pay-logo.png') }}" alt="Amazon Pay"
                    class="h-8">
            </div>

            <!-- Button Section -->
            <div class="mt-4  border-gray-300 p-4">
                <a href="{{ $course->redirect_url ?: '#' }}"
                    target="{{ $course->redirect_url ? '_blank' : '_self' }}" rel="noopener noreferrer">
                    <button class="bg-blue-500 text-white w-full py-3 rounded-full font-bold">
                        Enroll in Course
                    </button>
                </a>
                <p class="text-center text-sm text-gray-500 mt-2">
                    30-Days Money Back Guarantee
                </p>
            </div>
        </div>
    </div>
</section>

<section class="sm:p-6">
    <div class="container mx-auto  gap-8 px-4 flex lg:flex-row">
        <div class="sm:p-12 w-full lg:w-2/3">
            <!-- Future Market Growth Section -->
            <div class="text-center mb-12 ">
                <div class="flex items-center justify-center space-x-4 my-6">
                    <span class="w-20 bg-orange-300 h-[4px]"></span>
                    <h2 class="text-xl font-bold text-gray-700 text-center">
                        FUTURE MARKET GROWTH
                    </h2>
                    <span class="w-20 bg-orange-300 h-[4px]"></span>
                </div>

                <div class=" gap-8 flex flex-col lg:flex-row">
                    <div class="shadow-md rounded-lg p-8 flex flex-col justify-center items-center">
                        <p class="text-xl font-semibold text-black bg-pink-100 rounded-full mb-2 p-4 w-40">8.83 Billion
                        </p>
                        <p class="text-gray-600">Expected psychology market growth by the end of 2025</p>
                    </div>
                    <div class="shadow-md rounded-lg p-8 flex flex-col justify-center items-center">
                        <p class="text-xl font-semibold text-black bg-pink-100 rounded-full mb-2 p-4 w-40">44.1% Growth
                        </p>
                        <p class="text-gray-600">Increased in growth in different learning organizations</p>
                    </div>
                </div>
            </div>

            <!-- Career Opportunities Section -->
            <div class="text-center py-12">
                <div class="flex items-center justify-center space-x-4 my-6">
                    <span class="w-20 bg-orange-300 h-[4px]"></span>
                    <h2 class="text-xl font-bold text-gray-700 text-center">
                        CAREER OPPORTUNITIES
                    </h2>
                    <span class="w-20 bg-orange-300 h-[4px]"></span>
                </div>

                <!-- Toggle Buttons -->
                <div class="flex justify-center border border-gray-300 rounded-lg mb-6 inline-flex">
                    <button
                        class="px-6 py-2 bg-red-500 text-white rounded-l-lg shadow-md focus:outline-none focus:ring-2 focus:ring-red-500 sm:w-64">
                        Machine Learning Engineer
                    </button>
                    <button
                        class="px-6 py-2 bg-gray-100 text-gray-700 rounded-r-lg shadow-md hover:bg-red-500 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-500 sm:w-64">
                        AI Engineer
                    </button>
                </div>

                <!-- Content Section -->
                <div class="bg-white shadow-md rounded-lg p-6 flex sm:flex-row items-center border border-gray-300">
                    <!-- Average Salary Section -->
                    <div class="w-1/2 text-left border-r border-gray-300 p-6">
                        <p class="text-sm font-normal mb-2">Average Salary</p>
                        <p class="text-2xl font-bold text-black">£71k - £100k <span class="text-lg text-gray-600">per
                                Annum</span>
                        </p>
                    </div>

                    <!-- Hiring Companies Section -->
                    <div class="w-1/2 p-6 text-left">
                        <p class="text-sm font-normal mb-2">Hiring Companies</p>
                        <div class="flex justify-start space-x-4">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/4/44/Microsoft_logo.svg"
                                alt="Microsoft" class="h-8">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/d/de/Amazon_icon.png"
                                alt="Amazon" class="h-8">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/6/68/Oracle_logo.svg"
                                alt="Oracle" class="h-8">
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>
<section class="bg-gray-100 sm:p-6">
    <div class="container mx-auto  gap-8 px-4 flex flex-row">
        <div class=" py-12 px-6 lg:w-2/3">
            <!-- Certifications Section -->
            <div class="text-center mb-12">
                <h2 class="text-lg font-bold text-gray-800 mb-6">CERTIFICATIONS</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Certificate 1 -->
                    <div class="  p-6 text-center">
                        <img src="{{ $course->CourseCertifications[0]->image ?? URL::asset('assets_frontend/assets/certificate-image.png') }}"
                            class=" mb-4 shadow-md rounded-md h-90 shadow-lg rounded-lg"
                            alt="{{ $course->CourseCertifications[0]->image_alt ?? '' }}">

                        <div class="flex justify-center items-center text-gray-500 mt-12">
                            <i class="fas fa-file-alt mr-2 text-2xl"></i>
                            <span>Certificate</span>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">
                            {{ $course->CourseCertifications[0]->title ?? 'Certificate of Readiness' }}</h3>
                        <p class="text-gray-600 text-sm mb-4">
                            {{ $course->CourseCertifications[0]->description_one ?? 'Prove your mastery of business fundamentals.' }}<br>
                            <br>
                            {{ $course->CourseCertifications[0]->description_two ?? ' Earn by completing the three-course CORe curriculum and passing the exam.' }}
                        </p>

                    </div>

                    <!-- Certificate 2 -->
                    <div class="  p-6 text-center">
                        <img src="{{ $course->CourseCertifications[1]->image ?? URL::asset('assets_frontend/assets/certificate-image.png') }}"
                            class=" mb-4 shadow-md rounded-md h-90 shadow-lg rounded-lg"
                            alt="{{ $course->CourseCertifications[1]->image_alt ?? '' }}">

                        <div class="flex justify-center items-center text-gray-500 mt-12">
                            <i class="fas fa-file-alt mr-2 text-2xl"></i>
                            <span>Certificate</span>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">
                            {{ $course->CourseCertifications[1]->title ?? 'Certificate of Readiness' }}</h3>
                        <p class="text-gray-600 text-sm mb-4">
                            {{ $course->CourseCertifications[1]->description_one ?? 'Prove your mastery of business fundamentals.' }}<br>
                            <br>
                            {{ $course->CourseCertifications[1]->description_two ?? ' Earn by completing the three-course CORe curriculum and passing the exam.' }}
                        </p>

                    </div>
                </div>
                <!-- View More Button -->
                {{-- <a class="text-color-one inline-block mt-6 px-6 py-3  border border-orange-600  font-bold  hover:text-orange-600 hover:bg-orange-200  transition-colors duration-300"
                    href="#">
                    View more Certifications →
                </a> --}}

            </div>
        </div>
    </div>
</section>

<!-- Learner Stories Section -->
<section class=" sm:p-6">
    <div class="container mx-auto  gap-8 px-4 flex flex-row">
        <div class="py-12 px-6 lg:w-2/3">

            <div class="mb-12">
                <h2 class="text-center text-lg font-semibold text-gray-800 mb-6">LEARNER STORIES</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Story 1 -->

                    <div class="bg-pink-100 shadow-lg rounded-lg p-6">
                        <div class=" flex justify-center items-center ">
                            <img src="{{ $course->courseLearnerStories[0]->image ?? URL::asset('assets_frontend/assets/testimonial-1.png') }}"
                                class="h-16 w-16 rounded-full shadow-md mr-4 transform -translate-y-12"
                                alt="{{ $course->courseLearnerStories[0]->image_alt ?? '' }}">

                        </div>
                        <p class="text-gray-600 text-sm">
                            {{ $course->courseLearnerStories[0]->comment ?? 'no story found' }}
                        </p>
                        <div class="flex flex-row justify-between mt-2">
                            <h3 class="font-bold text-gray-800 text-sm">
                                {{ $course->courseLearnerStories[0]->name ?? 'Jimmy Havard' }}</h3>
                            <p class="text-sm text-gray-600">
                                {{ $course->courseLearnerStories[0]->designation ?? 'Psychologist at NTH' }}</p>
                        </div>
                    </div>
                    <!-- Story 2 -->
                    <div class=" bg-purple-50 shadow-lg rounded-lg p-6 gap-4">
                        <div class=" flex justify-center items-center ">
                            <img src="{{ $course->courseLearnerStories[1]->image ?? URL::asset('assets_frontend/assets/testimonial-1.png') }}"
                                class="h-16 w-16 rounded-full shadow-md mr-4 transform -translate-y-12"
                                alt="{{ $course->courseLearnerStories[1]->image_alt ?? '' }}">

                        </div>
                        <p class="text-gray-600 text-sm">
                            {{ $course->courseLearnerStories[1]->comment ?? 'no story found' }}
                        </p>
                        <div class="flex flex-row justify-between mt-2">
                            <h3 class="font-bold text-gray-800 text-sm">
                                {{ $course->courseLearnerStories[1]->name ?? 'Amy Natasha' }}</h3>
                            <p class="text-sm text-gray-600">
                                {{ $course->courseLearnerStories[1]->designation ?? 'Psychologist at NTH' }}</p>
                        </div>
                    </div>
                </div>
                <!-- View More Button -->
                {{-- <div class="text-center mt-6">
                    <a class="text-color-one inline-block mt-6 px-6 py-3  border border-orange-600  font-bold  hover:text-orange-600 hover:bg-orange-200  transition-colors duration-300"
                        href="#">
                        View more Learner Stories →
                    </a>
                </div> --}}
            </div>
        </div>
    </div>
</section>

<!-- FAQs Section -->
<section class="bg-gray-100 sm:p-6">
    <div class="container mx-auto  gap-8 px-4 flex flex-row">
        <div class=" py-12 px-6 lg:w-2/3">

            <div>
                <h2 class="text-center text-lg font-semibold text-gray-800 mb-6">
                    Frequently Asked Questions (FAQs)
                </h2>
                <div class="space-y-4">
                    <!-- FAQ Item -->
                    @foreach ($course->courseFAQs as $faqs)
                        <div class="border rounded-lg">
                            <button
                                class="w-full text-left px-4 py-3 font-normal text-gray-800 bg-gray-300 flex justify-between items-center"
                                onclick="toggleDropdown(this)">
                                {{ $faqs->question ?? ' Is this course free for everyone or just for me?' }}
                                <span class="font-normal text-sm"><i class="fa fa-arrow-down"></i></span>
                            </button>


                            <div class="hidden px-4 py-2 bg-gray-50 text-gray-700">
                                {{ $faqs->answer ?? '  This course is free for everyone. You can enroll and access all materials without any cost.' }}
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.12.0/dist/cdn.min.js"></script>


<script>
    document.addEventListener("DOMContentLoaded", () => {
      const tabs = document.querySelectorAll(".tab-btn");
      const tabContents = document.querySelectorAll(".tab-content");

      tabs.forEach((tab) => {
        tab.addEventListener("click", () => {
          // Remove active styles from all tabs
          tabs.forEach((t) => t.classList.remove("text-orange-500"));
          tab.classList.add("text-orange-500");

          // Hide all tab contents
          tabContents.forEach((content) => content.classList.add("hidden"));

          // Show active tab content
          const activeTab = tab.getAttribute("data-tab");
          document.getElementById(activeTab).classList.remove("hidden");
        });
      });
    });

  </script>


<script>
 function toggleDetails(index) {
     const details = document.getElementById("details-" + index);
     details.classList.toggle("hidden");
 }
</script>

  <script>
    function toggleDropdown(button) {
      const content = button.nextElementSibling; // Get the answer section (next sibling)
      content.classList.toggle('hidden'); // Toggle visibility
    }
  </script>
@endsection
