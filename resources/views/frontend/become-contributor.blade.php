<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
    <section class="binduz-er-about-us-area pb-60">
        <div class="container px-5">
            <div class="row align-items-center" style="background-color: rgb(238, 238, 238);border-radius: 0 0 20px 20px;">
                <!-- Text Content -->
                <div class="col-lg-6 text-center">
                    <h2 class="fw-bold">Come contribute with us</h2>
                    <p>Become an contributor and change lives — including your own</p>
                    <a href="{{ route('login') }}" class="btn btn-primary w-full"
                    style="background-color: #F63A3A; border-color: #F63A3A;">Become a Contributor</a>
                </div>

                <!-- Image -->
                <div class="col-lg-6 text-center">
                    <div class="binduz-er-about-us-thumb" style="width: 100%;">
                        <img src="{{ $aboutUs->image ?? URL::asset('/assets_frontend/images/contributor-banner-image.png') }}"
                            alt="Instructor" style="width: 100%; height: auto;">
                    </div>
                </div>
            </div>
        </div>
        <!-- Feature Section -->
        <div class="container text-center feature-section">
            <h2 class="fw-bold mb-5">So many reasons to start</h2>

            <div class="row">
                <!-- Feature 1 -->
                <div class="col-md-4">
                    <img src="{{ URL::asset('/assets_frontend/images/one-number.png') }}" alt="Teach your way"
                        class="feature-icon mb-3">
                    <h5 class="fw-bold">Contribute your way</h5>
                    <p>Publish the content you want, in the way you want, and always have control of your own content.</p>
                </div>

                <!-- Feature 2 -->
                <div class="col-md-4">
                    <img src="{{ URL::asset('/assets_frontend/images/two-number.png') }}" alt="Inspire learners"
                        class="feature-icon mb-3">
                    <h5 class="fw-bold">Inspire contributors</h5>
                    <p>Contribute what you know and help others explore their interests, gain new skills, and advance their
                        careers.</p>
                </div>

                <!-- Feature 3 -->
                <div class="col-md-4">
                    <img src="{{ URL::asset('/assets_frontend/images/three-number.png') }}" alt="Get rewarded"
                        class="feature-icon mb-3">
                    <h5 class="fw-bold">Get rewarded</h5>
                    <p>Expand your professional network, build your expertise, and earn money on each paid enrollment.</p>
                </div>
            </div>
        </div>


        <div class=" container">
            <div class="row">
                <div class=" col-lg-6">
                    <div class="binduz-er-about-us-content">
                        <h4 class="binduz-er-title">Become Contributor</h4>
                        <p>{{ $aboutUs->about_us ?? 'Are looking beyond ideation stage to, at the very least, beta, and for companies corporate-ready. Retailers want to see it all, so they usually have not precisely identified one tech they want to focus on. Even so, many believe there are less problematic and more effective ways to approach outdoors overcrowding than to avoid geotagging – it’s just not that simple. In her blog post, Williams recommends structural reforms for the USA,' }}
                        </p>
                    </div>
                </div>
                <div class=" col-lg-6">
                    <div class="binduz-er-about-us-content">
                        <h4 class="binduz-er-title">Mission & Vision</h4>
                        <p>{{ $aboutUs->mission_vision ?? 'Are looking beyond ideation stage to, at the very least, beta, and for companies corporate-ready. Retailers want to see it all, so they usually have not precisely identified one tech they want to focus on. Even so, many believe there are less problematic and more effective ways to approach outdoors overcrowding than to avoid geotagging – it’s just not that simple. In her blog post, Williams recommends structural reforms for the USA,' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class=" col-lg-3 col-md-6">
                    <div class="binduz-er-about-us-box">
                        <div class="binduz-er-icon">
                            <img src="{{ URL::asset('/assets_frontend/images/icon/1.png') }}" alt="">
                        </div>
                        <h4 class="binduz-er-title">Interviews</h4>
                        <p>Are you ready to contribute with us.</p>
                    </div>
                </div>
                <div class=" col-lg-3 col-md-6">
                    <div class="binduz-er-about-us-box">
                        <div class="binduz-er-icon">
                            <img src="{{ URL::asset('/assets_frontend/images/icon/2.png') }}" alt="">
                        </div>
                        <h4 class="binduz-er-title">Success Stories</h4>
                        <p>Are you ready to contribute with us.</p>
                    </div>
                </div>
                <div class=" col-lg-3 col-md-6">
                    <div class="binduz-er-about-us-box">
                        <div class="binduz-er-icon">
                            <img src="{{ URL::asset('/assets_frontend/images/icon/3.png') }}" alt="">
                        </div>
                        <h4 class="binduz-er-title">Business Ideas</h4>
                        <p>Are you ready to contribute with us.</p>
                    </div>
                </div>
                <div class=" col-lg-3 col-md-6">
                    <div class="binduz-er-about-us-box">
                        <div class="binduz-er-icon">
                            <img src="{{ URL::asset('/assets_frontend/images/icon/4.png') }}" alt="">
                        </div>
                        <h4 class="binduz-er-title">Blogs</h4>
                        <p>Are you ready to contribute with us.</p>
                    </div>
                </div>
            </div>
            <div class="row mt-60 align-items-center">
                <div class=" col-lg-6">
                    @if (isset($aboutUs))
                        <div class="binduz-er-about-play-thumb">
                            @php
                                // Extract video ID
                                $videoId = '';
                                if (strpos($aboutUs->video_link, 'watch?v=') !== false) {
                                    parse_str(parse_url($aboutUs->video_link, PHP_URL_QUERY), $queryParams);
                                    $videoId = $queryParams['v'] ?? '';
                                } elseif (strpos($aboutUs->video_link, 'youtu.be/') !== false) {
                                    $videoId = basename(parse_url($aboutUs->video_link, PHP_URL_PATH));
                                }

                            @endphp
                            <img src="{{ URL::asset('/assets_frontend/images/about-play-thumb.png') }}" alt="">
                            <div class="binduz-er-play">
                                <a href="https://www.youtube.com/watch?v={{ $videoId }}" class="binduz-er-video-popup"
                                    data-video-id="{{ $videoId }}">
                                    <i class="fas fa-play"></i>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
                <div class=" col-lg-6">
                    <div class="binduz-er-about-play-content">
                        <h3 class="binduz-er-title">You can trust us very easily</h3>
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" href="#pills-home"
                                    role="tab" aria-controls="pills-home" aria-selected="true">Mission #01</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" href="#pills-profile"
                                    role="tab" aria-controls="pills-profile" aria-selected="false">Mission #02</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" href="#pills-contact"
                                    role="tab" aria-controls="pills-contact" aria-selected="false">Mission #03</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                                aria-labelledby="pills-home-tab">
                                <div class="binduz-er-text">
                                    <p>{{ $aboutUs->mission_one ?? 'Are looking beyond ideation stage to, at the very least, beta, and for companies corporate-ready. Retailers want to see it all, so they usually have not precisely identified one tech they want to focus on. Even so, many believe there are less problematic and more effective ways to approach outdoors overcrowding than to avoid geotagging – it’s just not that simple. ' }}
                                    </p>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                                aria-labelledby="pills-profile-tab">
                                <div class="binduz-er-text">
                                    <p>{{ $aboutUs->mission_two ?? 'Are looking beyond ideation stage to, at the very least, beta, and for companies corporate-ready. Retailers want to see it all, so they usually have not precisely identified one tech they want to focus on. Even so, many believe there are less problematic and more effective ways to approach outdoors overcrowding than to avoid geotagging – it’s just not that simple. ' }}
                                    </p>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-contact" role="tabpanel"
                                aria-labelledby="pills-contact-tab">
                                <div class="binduz-er-text">
                                    <p>{{ $aboutUs->mission_three ?? 'Are looking beyond ideation stage to, at the very least, beta, and for companies corporate-ready. Retailers want to see it all, so they usually have not precisely identified one tech they want to focus on. Even so, many believe there are less problematic and more effective ways to approach outdoors overcrowding than to avoid geotagging – it’s just not that simple. ' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container ">
            <div class="row align-items-center p-5" style="background-color: rgb(238, 238, 238);">
                <!-- Text Content -->
                <div class="col-lg-12 text-center">
                    <h2 class="fw-bold">Come a contributor today</h2>
                    <p>Become an contributor and change lives — including your own</p>
                    <a href="{{ route('login') }}" class="btn btn-primary w-full"
                        style="background-color: #5624d0; border-color: #5624d0;">Get Started</a>
                </div>

                <!-- Image -->

            </div>
        </div>
    </section>
@endsection
