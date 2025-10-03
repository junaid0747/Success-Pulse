<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')

    <!--====== BINDUZ HERO PART START ======-->

    <div class="hero-slide-active">
        @foreach ($todaysLatestItems as $index => $item)
            @php
                $bgClass = 'item-' . (($index % 3) + 1); // Cycles through item-1, item-2, item-3
            @endphp
            <div class="binduz-er-hero-area d-flex align-items-center">
                <div class="binduz-er-bg-cover {{ $bgClass }}"
                    style="background-image: url('{{ asset($item->image) }}');"></div>

                <div class="container">
                    <div class="row">
                        <div class="col-lg-5 col-md-7">
                            <div class="binduz-er-hero-news-content">
                                <div class="binduz-er-hero-meta">
                                    <div class="binduz-er-meta-category">
                                        <a
                                            href="{{ route('blog-detail', $item->slug) }}">{{ $item->category->isNotEmpty() ? $item->category->first()->category->name : 'Technology' }}</a>
                                    </div>
                                    <div class="binduz-er-meta-date">
                                        <span><i class="fal fa-calendar-alt"></i>
                                            {{ formatDate($item->created_at ?? now()) }}</span>
                                    </div>
                                </div>
                                <div class="binduz-er-hero-title">
                                    <h3 class="binduz-er-title"><a
                                            href="{{ route('blog-detail', $item->slug) }}">{{ $item->title }}</a></h3>
                                </div>
                                <div class="binduz-er-meta-author">
                                    <div class="binduz-er-author">
                                        <img src="{{ URL::asset('/assets_frontend/images/user-1.png') }}" alt="">
                                        <span>By <span>{{ $item->author }}</span></span>
                                    </div>
                                    <div class="binduz-er-meta-list">
                                        <ul>
                                            {{-- <li><i class="fal fa-eye"></i> 5k</li> --}}

                                            <li>
                                                <i class="fal fa-heart"></i>{{ $item->allLikes->count() }}

                                            </li>

                                            <li><i class="fal fa-comments"></i> {{ $item->comments->count() ?? '0' }}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="binduz-er-hero-weather d-flex justify-content-end">
                                <div class="binduz-er-weather-item">
                                    <img src="{{ URL::asset('/assets_frontend/images/icon/icon-1.png') }}" alt="">
                                    <h5 class="binduz-er-title">Melbourne</h5>
                                    <span>31°C / 25 - 32°C</span>
                                </div>
                                <div class="binduz-er-weather-item">
                                    <img src="{{ URL::asset('/assets_frontend/images/icon/icon-2.png') }}" alt="">
                                    <h5 class="binduz-er-title">New York </h5>
                                    <span>31°C / 25 - 32°C</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- @if (count($todaysLatestItems) > 1)
        <div class="hero-portal-area">
            <div class="binduz-er-hero-news-portal hero-portal-active">
                @foreach ($todaysLatestItems as $item)
                    <div class="binduz-er-news-portal-item">
                        <div class="binduz-er-thumb hero-portal-images">
                            <a href="{{ route('blog-detail', $item->slug) }}" class="blogs-image">
                                <img src="{{ $item->image ?? URL::asset('/assets_frontend/images/news-portal-1.jpg') }}"
                                    alt="">
                            </a>
                        </div>
                        <div class="binduz-er-content">
                            <div class="binduz-er-post-meta-date">
                                <span><i class="fal fa-calendar-alt"></i>
                                    {{ formatDate($item->created_at ?? now()) }}</span>
                            </div>
                            <h4 class="binduz-er-title">
                                <a
                                    href="{{ route('blog-detail', $item->slug) }}">{{ \Illuminate\Support\Str::words($item->title, 4, '...') }}</a>
                            </h4>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif --}}


    <!--====== BINDUZ HERO PART ENDS ======-->


    <!--====== BINDUZ FEATURED PART START ======-->


    <section class="binduz-er-featured-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-md-6">
                    <div class="binduz-er-featured-slider mt-30">
                        <div class="binduz-er-featured-title">
                            <h3 class="binduz-er-title">Success Stories</h3>
                        </div>
                        <div class="binduz-er-featured-slider-item">
                            @foreach ($successStories as $story)
                                <div class="binduz-er-trending-news-list-box">
                                    <div class="binduz-er-thumb success-story-image">
                                        <img src="{{ URL::asset($story->image) }}" alt="{{ $story->title }}">
                                    </div>
                                    <div class="binduz-er-content">
                                        <div class="binduz-er-meta-item">
                                            <div class="binduz-er-meta-categories">
                                                <a
                                                    href="{{ route('success-stories-detail', $story->slug) }}">{{ $story->category->isNotEmpty() ? $story->category->first()->category->name : 'General' }}</a>
                                            </div>
                                            <div class="binduz-er-meta-date">
                                                <span><i class="fal fa-calendar-alt"></i>
                                                    {{ $story->created_at->format('d M Y') }}</span>
                                            </div>
                                        </div>
                                        <div class="binduz-er-trending-news-list-title">
                                            <h4 class="binduz-er-title">
                                                <a
                                                    href="{{ route('success-stories-detail', $story->slug) }}">{{ $story->title }}</a>
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 col-md-6">
                    @foreach ($successStories->take(2) as $story)
                        <div class="binduz-er-trending-news-item mb-30 success-story-image">
                            <img src="{{ URL::asset($story->image) }}" alt="{{ $story->title }}">
                            <div class="binduz-er-trending-news-overlay">
                                <div class="binduz-er-trending-news-meta">
                                    <div class="binduz-er-meta-categories">
                                        <a
                                            href="{{ route('success-stories-detail', $story->slug) }}">{{ $story->category->isNotEmpty() ? $story->category->first()->category->name : 'General' }}</a>
                                    </div>
                                    <div class="binduz-er-meta-date">
                                        <span><i class="fal fa-calendar-alt"></i>
                                            {{ $story->created_at->format('d M Y') }}</span>
                                    </div>
                                    <div class="binduz-er-trending-news-title">
                                        <h3 class="binduz-er-title"><a
                                                href="{{ route('success-stories-detail', $story->slug) }}">{{ $story->title }}</a>
                                        </h3>
                                    </div>
                                </div>
                                <div class="binduz-er-news-share">
                                    <a href="#"><i class="fal fa-share"></i></a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>


            </div>
        </div>
    </section>


    <!--====== BINDUZ FEATURED PART ENDS ======-->

    <!--====== BINDUZ VIDEO POST PART START ======-->

    <section class="binduz-er-video-post-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="binduz-er-video-post-topbar">
                        <div class="binduz-er-video-post-title">
                            <h3 class="binduz-er-title">Interviews</h3>
                        </div>
                    </div>
                </div>
                <div class="  col-lg-4">
                    <div class="binduz-er-video-post-tab">
                        <ul class="nav nav-pills justify-content-lg-end justify-content-start" id="pills-tab-2"
                            role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="pills-21-tab" data-bs-toggle="pill" href="#pills-21"
                                    role="tab" aria-controls="pills-21" aria-selected="true">Trending</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-22-tab" data-bs-toggle="pill" href="#pills-22"
                                    role="tab" aria-controls="pills-22" aria-selected="false">Popular</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-23-tab" data-bs-toggle="pill" href="#pills-23"
                                    role="tab" aria-controls="pills-23" aria-selected="false">Latest</a>
                            </li>
                            {{-- <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-24-tab" data-bs-toggle="pill" href="#pills-24"
                                    role="tab" aria-controls="pills-24" aria-selected="false">Health</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-25-tab" data-bs-toggle="pill" href="#pills-25"
                                    role="tab" aria-controls="pills-25" aria-selected="false">Nature</a>
                            </li> --}}
                        </ul>
                    </div>
                </div>
            </div>
            <div class="tab-content" id="pills-tabContent-2">
                <div class="tab-pane fade show active" id="pills-21" role="tabpanel" aria-labelledby="pills-21-tab">
                    <div class="row">
                        @foreach ($trendingInterviews as $index => $interview)
                            @php
                                // Extract video ID
                                $videoId = '';
                                if (strpos($interview->video_link, 'watch?v=') !== false) {
                                    parse_str(parse_url($interview->video_link, PHP_URL_QUERY), $queryParams);
                                    $videoId = $queryParams['v'] ?? '';
                                } elseif (strpos($interview->video_link, 'youtu.be/') !== false) {
                                    $videoId = basename(parse_url($interview->video_link, PHP_URL_PATH));
                                }

                                // Define layout positions
                                $class = '';
                                if ($index == 0) {
                                    $class = 'col-lg-3 col-md-6 order-lg-1 order-1';
                                } elseif ($index == 1) {
                                    $class = 'col-lg-6 order-lg-2 order-3';
                                } else {
                                    $class = 'col-lg-3 col-md-6 order-lg-3 order-2';
                                }
                            @endphp

                            <div class="{{ $class }}">
                                <div class="binduz-er-video-post-item">
                                    <div class="binduz-er-trending-news-list-box {{ $index == 1 ? 'main-item' : '' }}">
                                        <div class="binduz-er-thumb success-story-image">
                                            <img src="{{ $interview->image ?? URL::asset('/assets_frontend/images/video-post-thumb-1.png') }}"
                                                alt="">
                                            <div class="binduz-er-play">
                                                <a href="https://www.youtube.com/watch?v={{ $videoId }}"
                                                    class="binduz-er-video-popup" data-video-id="{{ $videoId }}">
                                                    <i class="fas fa-play"></i>
                                                </a>
                                            </div>

                                        </div>
                                        <div class="binduz-er-content">
                                            <div class="binduz-er-meta-item">
                                                <div class="binduz-er-meta-categories">
                                                    <a href="{{ route('interview-detail', $interview->slug) }}">Interview</a>
                                                </div>
                                                <div class="binduz-er-meta-date">
                                                    <span><i class="fal fa-calendar-alt"></i>
                                                        {{ date('jS F Y', strtotime($interview->created_at)) }}</span>
                                                </div>
                                            </div>
                                            <div class="binduz-er-trending-news-list-title">
                                                <h4 class="binduz-er-title"><a
                                                        href="{{ route('interview-detail', $interview->slug) }}">{{ $interview->title }}</a>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>




                <div class="tab-pane fade" id="pills-22" role="tabpanel" aria-labelledby="pills-22-tab">
                    <div class="row">
                        @foreach ($popularInterviews as $index => $interview)
                            @php
                                // Extract video ID
                                $videoId = '';
                                if (strpos($interview->video_link, 'watch?v=') !== false) {
                                    parse_str(parse_url($interview->video_link, PHP_URL_QUERY), $queryParams);
                                    $videoId = $queryParams['v'] ?? '';
                                } elseif (strpos($interview->video_link, 'youtu.be/') !== false) {
                                    $videoId = basename(parse_url($interview->video_link, PHP_URL_PATH));
                                }

                                // Define layout positions
                                $class = '';
                                if ($index == 0) {
                                    $class = 'col-lg-3 col-md-6 order-lg-1 order-1';
                                } elseif ($index == 1) {
                                    $class = 'col-lg-6 order-lg-2 order-3';
                                } else {
                                    $class = 'col-lg-3 col-md-6 order-lg-3 order-2';
                                }
                            @endphp

                            <div class="{{ $class }}">
                                <div class="binduz-er-video-post-item">
                                    <div class="binduz-er-trending-news-list-box {{ $index == 1 ? 'main-item' : '' }}">
                                        <div class="binduz-er-thumb success-story-image">
                                            <img src="{{ $interview->image ?? URL::asset('/assets_frontend/images/video-post-thumb-1.png') }}"
                                                alt="">
                                            <div class="binduz-er-play">
                                                <a href="https://www.youtube.com/watch?v={{ $videoId }}"
                                                    class="binduz-er-video-popup" data-video-id="{{ $videoId }}">
                                                    <i class="fas fa-play"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="binduz-er-content">
                                            <div class="binduz-er-meta-item">
                                                <div class="binduz-er-meta-categories">
                                                    <a href="{{ route('interview-detail', $interview->slug) }}">Interview</a>
                                                </div>
                                                <div class="binduz-er-meta-date">
                                                    <span><i class="fal fa-calendar-alt"></i>
                                                        {{ date('jS F Y', strtotime($interview->created_at)) }}</span>
                                                </div>
                                            </div>
                                            <div class="binduz-er-trending-news-list-title">
                                                <h4 class="binduz-er-title"><a
                                                        href="{{ route('interview-detail', $interview->slug) }}">{{ $interview->title }}</a>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-23" role="tabpanel" aria-labelledby="pills-23-tab">
                    <div class="row">
                        @foreach ($latestInterviews as $index => $interview)
                            @php
                                // Extract video ID
                                $videoId = '';
                                if (strpos($interview->video_link, 'watch?v=') !== false) {
                                    parse_str(parse_url($interview->video_link, PHP_URL_QUERY), $queryParams);
                                    $videoId = $queryParams['v'] ?? '';
                                } elseif (strpos($interview->video_link, 'youtu.be/') !== false) {
                                    $videoId = basename(parse_url($interview->video_link, PHP_URL_PATH));
                                }

                                // Define layout positions
                                $class = '';
                                if ($index == 0) {
                                    $class = 'col-lg-3 col-md-6 order-lg-1 order-1';
                                } elseif ($index == 1) {
                                    $class = 'col-lg-6 order-lg-2 order-3';
                                } else {
                                    $class = 'col-lg-3 col-md-6 order-lg-3 order-2';
                                }
                            @endphp

                            <div class="{{ $class }}">
                                <div class="binduz-er-video-post-item">
                                    <div class="binduz-er-trending-news-list-box {{ $index == 1 ? 'main-item' : '' }}">
                                        <div class="binduz-er-thumb success-story-image">
                                            <img src="{{ $interview->image ?? URL::asset('/assets_frontend/images/video-post-thumb-1.png') }}"
                                                alt="">
                                            <div class="binduz-er-play">
                                                <a href="https://www.youtube.com/watch?v={{ $videoId }}"
                                                    class="binduz-er-video-popup" data-video-id="{{ $videoId }}">
                                                    <i class="fas fa-play"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="binduz-er-content">
                                            <div class="binduz-er-meta-item">
                                                <div class="binduz-er-meta-categories">
                                                    <a href="{{ route('interview-detail', $interview->slug) }}">Interview</a>
                                                </div>
                                                <div class="binduz-er-meta-date">
                                                    <span><i class="fal fa-calendar-alt"></i>
                                                        {{ date('jS F Y', strtotime($interview->created_at)) }}</span>
                                                </div>
                                            </div>
                                            <div class="binduz-er-trending-news-list-title">
                                                <h4 class="binduz-er-title"><a
                                                        href="{{ route('interview-detail', $interview->slug) }}">{{ $interview->title }}</a>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--====== BINDUZ VIDEO POST PART ENDS ======-->

    <!--====== BINDUZ TRENDING TODAY PART START ======-->

    <section class="binduz-er-trending-today-area">
        <div class="binduz-er-bg-cover"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="binduz-er-trending-today-topbar">
                        <div class="binduz-er-trending-today-title">
                            <h3 class="binduz-er-title">What's trending today</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach ($trending as $item)
                    <div class="col-lg-3 col-md-6">
                        <div class="binduz-er-trending-today-item">
                            <div class="binduz-er-trending-news-list-box">
                                <div class="binduz-er-thumb success-story-image">
                                    <img src="{{ URL::asset($item->image ?? '/assets_frontend/images/default.png') }}"
                                        alt="">
                                </div>
                                <div class="binduz-er-content">
                                    <div class="binduz-er-meta-item">
                                        <div class="binduz-er-meta-categories">
                                            <a href="#">{{ $item->category->isNotEmpty() ? $item->category->first()->category->name : 'Uncategorized' }}</a>
                                        </div>
                                        <div class="binduz-er-meta-date">
                                            <span><i class="fal fa-calendar-alt"></i>
                                                {{ $item->created_at->format('jS F Y') }}</span>
                                        </div>
                                    </div>
                                    <div class="binduz-er-trending-news-list-title">
                                        <h4 class="binduz-er-title">
                                            <a href="#">
                                                {{ $item->title }}
                                            </a>
                                        </h4>
                                    </div>
                                    <div class="binduz-er-meta-likes">
                                        <span><i class="fas fa-heart"></i> {{ $item->likes }} Likes</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>

    <!--====== BINDUZ TRENDING TODAY PART ENDS ======-->

    <!--====== BINDUZ MAIN POSTS PART START ======-->

    <section class="binduz-er-main-posts-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="binduz-er-video-post-topbar">
                        <div class="binduz-er-video-post-title">
                            <h3 class="binduz-er-title">Business Ideas</h3>
                        </div>
                    </div>
                    <div class="row">
                        @foreach ($businessIdeas as $idea)
                            <div class="col-xl-4 col-lg-6 col-md-6">
                                <div class="binduz-er-main-posts-item">
                                    <div class="binduz-er-trending-news-list-box">
                                        <div class="binduz-er-thumb success-story-image">
                                            <img src="{{ asset($idea->image ?? '/assets_frontend/images/default.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="binduz-er-content">
                                            <div class="binduz-er-meta-item">
                                                <div class="binduz-er-meta-categories">
                                                    <a
                                                        href="{{ route('business-ideas-detail', $idea->slug) }}">{{ $idea->category->isNotEmpty() ? $idea->category->first()->category->name : 'Uncategorized' }}</a>
                                                </div>
                                                <div class="binduz-er-meta-date">
                                                    <span><i class="fal fa-calendar-alt"></i>
                                                        {{ $idea->created_at->format('d F Y') }}</span>
                                                </div>
                                            </div>
                                            <div class="binduz-er-trending-news-list-title">
                                                <h4 class="binduz-er-title"><a
                                                        href="{{ route('business-ideas-detail', $idea->slug) }}">{{ $idea->title }}</a>
                                                </h4>
                                                <p>{!! Str::limit(strip_tags($idea->content), 100) !!}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="binduz-er-add pt-10">
                        <img src="{{ URL::asset('/assets_frontend/images/space-thumb.jpg') }}" alt="">
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!--====== BINDUZ TRENDING PART START ======-->

    <section class="binduz-er-trending-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 col-md-12">
                    <div
                        class="binduz-er-trending-news-topbar d-block d-md-flex justify-content-between align-items-center">
                        <div class="binduz-er-trending-box">
                            <div class="binduz-er-title">
                                <h3 class="binduz-er-title">Blogs</h3>
                            </div>
                        </div>

                        <div class="binduz-er-news-tab-btn d-flex justify-content-md-end justify-content-start">
                            <ul class="nav nav-pills " id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" id="pills-1-tab" data-bs-toggle="pill" href="#pills-1"
                                        role="tab" aria-controls="pills-1" aria-selected="true">Trending</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="pills-2-tab" data-bs-toggle="pill" href="#pills-2"
                                        role="tab" aria-controls="pills-2" aria-selected="false">Popular</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="pills-3-tab" data-bs-toggle="pill" href="#pills-3"
                                        role="tab" aria-controls="pills-3" aria-selected="false">Latest</a>
                                </li>
                                {{-- <li class="nav-item" role="presentation">
                                  <a class="nav-link" id="pills-4-tab" data-bs-toggle="pill" href="#pills-4" role="tab" aria-controls="pills-4" aria-selected="false">Health</a>
                              </li>
                              <li class="nav-item" role="presentation">
                                  <a class="nav-link" id="pills-5-tab" data-bs-toggle="pill" href="#pills-5" role="tab" aria-controls="pills-5" aria-selected="false">Nature</a>
                              </li> --}}
                            </ul>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="binduz-er-trending-news-list">
                                <div class="tab-content mt-50" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-1" role="tabpanel"
                                        aria-labelledby="pills-1-tab">
                                        <div class="row">
                                            <div class="col-lg-7 col-md-6">
                                                <div class="binduz-er-trending-box">
                                                    @if ($trendingBlogs->isNotEmpty())
                                                        <div class="binduz-er-trending-news-item">
                                                            <img src="{{ $trendingBlogs[0]->image ?? URL::asset('/assets_frontend/images/trending-thumb.png') }}"
                                                                alt="">
                                                            <div class="binduz-er-trending-news-overlay">
                                                                <div class="binduz-er-trending-news-meta">
                                                                    <div class="binduz-er-meta-categories">
                                                                        <a
                                                                            href="{{ route('blog-detail', $trendingBlogs[0]->slug) }}">{{ $trendingBlogs[0]->category->isNotEmpty() ? $trendingBlogs[0]->category->first()->category->name : 'Technology' }}</a>
                                                                    </div>
                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ formatDate($trendingBlogs[0]->created_at ?? now()) }}</span>
                                                                    </div>
                                                                    <div class="binduz-er-trending-news-title">
                                                                        <h3 class="binduz-er-title"><a
                                                                                href="{{ route('blog-detail', $trendingBlogs[0]->slug) }}">{{ $trendingBlogs[0]->title ?? 'A DJ’s mission to tell Asian American stories, track by track' }}</a>
                                                                        </h3>
                                                                    </div>
                                                                </div>
                                                                <div class="binduz-er-news-share">
                                                                    <a href="#"><i class="fal fa-share"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-lg-5 col-md-6">
                                                <div class="binduz-er-trending-news-list-item">
                                                    @foreach ($trendingBlogs->skip(1) as $blog)
                                                        <div class="binduz-er-trending-news-list-box ">
                                                            <div class="binduz-er-thumb blogs-image">
                                                                <img src="{{ $blog->image ?? URL::asset('/assets_frontend/images/trending-news-list-thumb-1.jpg') }}"
                                                                    alt="">
                                                            </div>
                                                            <div class="binduz-er-content">
                                                                <div class="binduz-er-meta-item">
                                                                    <div class="binduz-er-meta-categories">
                                                                        <a
                                                                            href="{{ route('blog-detail', $blog->slug) }}">{{ $blog->category->isNotEmpty() ? $blog->category->first()->category->name : 'Technology' }}</a>
                                                                    </div>
                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ formatDate($blog->created_at ?? now()) }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="binduz-er-trending-news-list-title">
                                                                    <h4 class="binduz-er-title"><a
                                                                            href="{{ route('blog-detail', $blog->slug) }}">{{ $blog->title ?? 'Bring iconic Japanese characters to life with' }}</a>
                                                                    </h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-2" role="tabpanel"
                                        aria-labelledby="pills-2-tab">
                                        <div class="row">
                                            <div class="col-lg-7 col-md-6">
                                                <div class="binduz-er-trending-box">
                                                    @if ($popularBlogs->isNotEmpty())
                                                        <div class="binduz-er-trending-news-item">
                                                            <img src="{{ $popularBlogs[0]->image ?? URL::asset('/assets_frontend/images/trending-thumb.png') }}"
                                                                alt="">
                                                            <div class="binduz-er-trending-news-overlay">
                                                                <div class="binduz-er-trending-news-meta">
                                                                    <div class="binduz-er-meta-categories">
                                                                        <a
                                                                            href="{{ route('blog-detail', $popularBlogs[0]->slug) }}">{{ $popularBlogs[0]->category->isNotEmpty() ? $popularBlogs[0]->category->first()->category->name : 'Technology' }}</a>
                                                                    </div>
                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ formatDate($popularBlogs[0]->created_at ?? now()) }}</span>
                                                                    </div>
                                                                    <div class="binduz-er-trending-news-title">
                                                                        <h3 class="binduz-er-title"><a
                                                                                href="{{ route('blog-detail', $popularBlogs[0]->slug) }}">{{ $popularBlogs[0]->title ?? 'A DJ’s mission to tell Asian American stories, track by track' }}</a>
                                                                        </h3>
                                                                    </div>
                                                                </div>
                                                                <div class="binduz-er-news-share">
                                                                    <a href="#"><i class="fal fa-share"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <p>No featured blogs available.</p>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-lg-5 col-md-6">
                                                <div class="binduz-er-trending-news-list-item">
                                                    @foreach ($popularBlogs->skip(1) as $popularBlog)
                                                        <div class="binduz-er-trending-news-list-box">
                                                            <div class="binduz-er-thumb">
                                                                <img src="{{ $popularBlog->image ?? URL::asset('/assets_frontend/images/trending-news-list-thumb-1.jpg') }}"
                                                                    alt="">
                                                            </div>
                                                            <div class="binduz-er-content">
                                                                <div class="binduz-er-meta-item">
                                                                    <div class="binduz-er-meta-categories">
                                                                        <a
                                                                            href="{{ route('blog-detail', $popularBlog->slug) }}">{{ $popularBlog->category->isNotEmpty() ? $popularBlog->category->first()->category->name : 'Technology' }}</a>
                                                                    </div>
                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ formatDate($popularBlog->created_at ?? now()) }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="binduz-er-trending-news-list-title">
                                                                    <h4 class="binduz-er-title"><a
                                                                            href="{{ route('blog-detail', $popularBlog->slug) }}">{{ $popularBlog->title ?? 'Default Title' }}</a>
                                                                    </h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="pills-3" role="tabpanel"
                                        aria-labelledby="pills-3-tab">
                                        <div class="row">
                                            <div class="col-lg-7 col-md-6">
                                                <div class="binduz-er-trending-box">
                                                    @if ($latestBlogs->isNotEmpty())
                                                        <div class="binduz-er-trending-news-item">
                                                            <img src="{{ $latestBlogs[0]->image ?? URL::asset('/assets_frontend/images/trending-thumb.png') }}"
                                                                alt="">
                                                            <div class="binduz-er-trending-news-overlay">
                                                                <div class="binduz-er-trending-news-meta">
                                                                    <div class="binduz-er-meta-categories">
                                                                        <a
                                                                            href="{{ route('blog-detail', $latestBlogs[0]->slug) }}">{{ $latestBlogs[0]->category->isNotEmpty() ? $latestBlogs[0]->category->first()->category->name : 'Technology' }}</a>
                                                                    </div>
                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ formatDate($latestBlogs[0]->created_at ?? now()) }}</span>
                                                                    </div>
                                                                    <div class="binduz-er-trending-news-title">
                                                                        <h3 class="binduz-er-title"><a
                                                                                href="{{ route('blog-detail', $latestBlogs[0]->slug) }}">{{ $latestBlogs[0]->title ?? 'A DJ’s mission to tell Asian American stories, track by track' }}</a>
                                                                        </h3>
                                                                    </div>
                                                                </div>
                                                                <div class="binduz-er-news-share">
                                                                    <a href="#"><i class="fal fa-share"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <p>No featured blogs available.</p>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-lg-5 col-md-6">
                                                <div class="binduz-er-trending-news-list-item">
                                                    @foreach ($latestBlogs->skip(1) as $latestBlog)
                                                        <div class="binduz-er-trending-news-list-box">
                                                            <div class="binduz-er-thumb">
                                                                <img src="{{ $latestBlog->image ?? URL::asset('/assets_frontend/images/trending-news-list-thumb-1.jpg') }}"
                                                                    alt="">
                                                            </div>
                                                            <div class="binduz-er-content">
                                                                <div class="binduz-er-meta-item">
                                                                    <div class="binduz-er-meta-categories">
                                                                        <a
                                                                            href="{{ route('blog-detail', $latestBlog->slug) }}">{{ $latestBlog->category->isNotEmpty() ? $latestBlog->category->first()->category->name : 'Technology' }}</a>
                                                                    </div>
                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ formatDate($latestBlog->created_at ?? now()) }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="binduz-er-trending-news-list-title">
                                                                    <h4 class="binduz-er-title"><a
                                                                            href="{{ route('blog-detail', $latestBlog->slug) }}">{{ $latestBlog->title ?? 'Default Title' }}</a>
                                                                    </h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="  col-lg-3 col-md-12">
                    <div class="binduz-er-sidebar-categories">
                        <div class="binduz-er-sidebar-title">
                            <h4 class="binduz-er-title">Categories</h4>
                        </div>
                        <div class="binduz-er-categories-list">
                            @foreach ($categories as $key => $category)
                                <div class="binduz-er-item">
                                    <a href="{{ route('blogs', ['category' => $category->id]) }}">
                                        <span>{{ $category->name ?? 'Category ' . ($key + 1) }}</span>
                                        <span
                                            class="binduz-er-number">{{ str_pad($key + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="binduz-er-trending-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div
                        class="binduz-er-trending-news-topbar d-block d-md-flex justify-content-between align-items-center">
                        <div class="binduz-er-trending-box">
                            <div class="binduz-er-title">
                                <h3 class="binduz-er-title">Business News</h3>
                            </div>
                        </div>

                        <div class="binduz-er-news-tab-btn d-flex justify-content-md-end justify-content-start">
                            <ul class="nav nav-pills " id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" id="pills-111-tab" data-bs-toggle="pill"
                                        href="#pills-111" role="tab" aria-controls="pills-111"
                                        aria-selected="true">Trending</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="pills-222-tab" data-bs-toggle="pill" href="#pills-222"
                                        role="tab" aria-controls="pills-222" aria-selected="false">Popular</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="pills-333-tab" data-bs-toggle="pill" href="#pills-333"
                                        role="tab" aria-controls="pills-333" aria-selected="false">Latest</a>
                                </li>
                                {{-- <li class="nav-item" role="presentation">
                                  <a class="nav-link" id="pills-4-tab" data-bs-toggle="pill" href="#pills-4" role="tab" aria-controls="pills-4" aria-selected="false">Health</a>
                              </li>
                              <li class="nav-item" role="presentation">
                                  <a class="nav-link" id="pills-5-tab" data-bs-toggle="pill" href="#pills-5" role="tab" aria-controls="pills-5" aria-selected="false">Nature</a>
                              </li> --}}
                            </ul>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="binduz-er-trending-news-list">
                                <div class="tab-content mt-50" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-111" role="tabpanel"
                                        aria-labelledby="pills-111-tab">
                                        <div class="row">
                                            @foreach ($latestBusinessNews->take(6) as $news)
                                                <div class="col-xl-4 col-lg-6 col-md-6">
                                                    <div class="binduz-er-main-posts-item">
                                                        <div class="binduz-er-trending-news-list-box">
                                                            <div class="binduz-er-thumb success-story-image">
                                                                <img src="{{ asset($news->image ?? '/assets_frontend/images/default.jpg') }}"
                                                                    alt="">
                                                            </div>
                                                            <div class="binduz-er-content">
                                                                <div class="binduz-er-meta-item">
                                                                    <div class="binduz-er-meta-categories">
                                                                        <a
                                                                            href="{{ route('business-news-detail', $news->slug) }}">{{ $news->category->isNotEmpty() ? $news->category->first()->category->name : 'Uncategorized' }}</a>
                                                                    </div>
                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ $news->created_at->format('d F Y') }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="binduz-er-trending-news-list-title">
                                                                    <h4 class="binduz-er-title"><a
                                                                            href="{{ route('business-news-detail', $news->slug) }}">{{ $news->title }}</a>
                                                                    </h4>
                                                                    <p>{!! Str::limit(strip_tags($news->content), 100) !!}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div class="col-xl-12 col-lg-12 col-md-6 my-4">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <a class="binduz-er-main-btn"
                                                        href="{{ route('business-news') }}">Explore All</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-222" role="tabpanel"
                                        aria-labelledby="pills-222-tab">
                                        <div class="row">
                                            @foreach ($popularBusinessNews->take(6) as $news)
                                                <div class="col-xl-4 col-lg-6 col-md-6">
                                                    <div class="binduz-er-main-posts-item">
                                                        <div class="binduz-er-trending-news-list-box">
                                                            <div class="binduz-er-thumb success-story-image">
                                                                <img src="{{ asset($news->image ?? '/assets_frontend/images/default.jpg') }}"
                                                                    alt="">
                                                            </div>
                                                            <div class="binduz-er-content">
                                                                <div class="binduz-er-meta-item">
                                                                    <div class="binduz-er-meta-categories">
                                                                        <a
                                                                            href="{{ route('business-news-detail', $news->slug) }}">{{ $news->category->isNotEmpty() ? $news->category->first()->category->name : 'Uncategorized' }}</a>
                                                                    </div>
                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ $news->created_at->format('d F Y') }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="binduz-er-trending-news-list-title">
                                                                    <h4 class="binduz-er-title"><a
                                                                            href="{{ route('business-news-detail', $news->slug) }}">{{ $news->title }}</a>
                                                                    </h4>
                                                                    <p>{!! Str::limit(strip_tags($news->content), 100) !!}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div class="col-xl-12 col-lg-12 col-md-6 my-4">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <a class="binduz-er-main-btn"
                                                        href="{{ route('business-news') }}">Explore All</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="pills-333" role="tabpanel"
                                        aria-labelledby="pills-333-tab">
                                        <div class="row">
                                            @foreach ($latestBusinessNews->take(6) as $news)
                                                <div class="col-xl-4 col-lg-6 col-md-6">
                                                    <div class="binduz-er-main-posts-item">
                                                        <div class="binduz-er-trending-news-list-box">
                                                            <div class="binduz-er-thumb success-story-image">
                                                                <img src="{{ asset($news->image ?? '/assets_frontend/images/default.jpg') }}"
                                                                    alt="">
                                                            </div>
                                                            <div class="binduz-er-content">
                                                                <div class="binduz-er-meta-item">
                                                                    <div class="binduz-er-meta-categories">
                                                                        <a
                                                                            href="{{ route('business-news-detail', $news->slug) }}">{{ $news->category->isNotEmpty() ? $news->category->first()->category->name : 'Uncategorized' }}</a>
                                                                    </div>
                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ $news->created_at->format('d F Y') }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="binduz-er-trending-news-list-title">
                                                                    <h4 class="binduz-er-title"><a
                                                                            href="{{ route('business-news-detail', $news->slug) }}">{{ $news->title }}</a>
                                                                    </h4>
                                                                    <p>{!! Str::limit(strip_tags($news->content), 100) !!}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div class="col-xl-12 col-lg-12 col-md-6 my-4">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <a class="binduz-er-main-btn"
                                                        href="{{ route('business-news') }}">Explore All</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="binduz-er-trending-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div
                        class="binduz-er-trending-news-topbar d-block d-md-flex justify-content-between align-items-center">
                        <div class="binduz-er-trending-box">
                            <div class="binduz-er-title">
                                <h3 class="binduz-er-title">Courses</h3>
                            </div>
                        </div>

                        <div class="binduz-er-news-tab-btn d-flex justify-content-md-end justify-content-start">
                            <ul class="nav nav-pills " id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" id="pills-112-tab" data-bs-toggle="pill"
                                        href="#pills-112" role="tab" aria-controls="pills-112"
                                        aria-selected="true">Trending</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="pills-223-tab" data-bs-toggle="pill" href="#pills-223"
                                        role="tab" aria-controls="pills-223" aria-selected="false">Popular</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="pills-334-tab" data-bs-toggle="pill" href="#pills-334"
                                        role="tab" aria-controls="pills-334" aria-selected="false">Latest</a>
                                </li>
                                {{-- <li class="nav-item" role="presentation">
                                  <a class="nav-link" id="pills-4-tab" data-bs-toggle="pill" href="#pills-4" role="tab" aria-controls="pills-4" aria-selected="false">Health</a>
                              </li>
                              <li class="nav-item" role="presentation">
                                  <a class="nav-link" id="pills-5-tab" data-bs-toggle="pill" href="#pills-5" role="tab" aria-controls="pills-5" aria-selected="false">Nature</a>
                              </li> --}}
                            </ul>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="binduz-er-trending-news-list">
                                <div class="tab-content mt-50" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-112" role="tabpanel"
                                        aria-labelledby="pills-112-tab">
                                        <div class="row">
                                            @foreach ($trendingCourses->take(6) as $course)
                                                <div class="col-xl-4 col-lg-6 col-md-6">
                                                    <div class="binduz-er-main-posts-item">
                                                        <div class="binduz-er-trending-news-list-box">
                                                            <div class="binduz-er-thumb success-story-image">
                                                                <img src="{{ asset($course->image ?? '/assets_frontend/images/default.jpg') }}"
                                                                    alt="">
                                                            </div>
                                                            <div class="binduz-er-content">
                                                                <div class="binduz-er-meta-item">
                                                                    <div class="binduz-er-meta-categories">
                                                                        <a
                                                                            href="{{ route('course-detail', $course->slug) }}">{{ $course->category->isNotEmpty() ? $course->category->first()->category->name : 'Uncategorized' }}</a>
                                                                    </div>
                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ $course->created_at->format('d F Y') }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="binduz-er-trending-news-list-title">
                                                                    <h4 class="binduz-er-title"><a
                                                                            href="#">{{ $course->heading ?? 'Full-Stack Web Development Course' }}</a>
                                                                    </h4>

                                                                </div>
                                                                <div class="binduz-er-meta-item my-2">

                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class=""></i>Price :
                                                                            {{ $course->course_price ?? '0' }}</span>
                                                                    </div>
                                                                    <div class="">
                                                                        <a
                                                                            href="{{ route('course-detail', $course->slug) }}"  class="btn rounded-lg download-btn">View
                                                                            Course</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div class="col-xl-12 col-lg-12 col-md-6 my-4">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <a class="binduz-er-main-btn"
                                                        href="{{ route('courses-category') }}">Explore All</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-223" role="tabpanel"
                                        aria-labelledby="pills-223-tab">
                                        <div class="row">
                                            @foreach ($popularCourses->take(6) as $course)
                                                <div class="col-xl-4 col-lg-6 col-md-6">
                                                    <div class="binduz-er-main-posts-item">
                                                        <div class="binduz-er-trending-news-list-box">
                                                            <div class="binduz-er-thumb success-story-image">
                                                                <img src="{{ asset($course->image ?? '/assets_frontend/images/default.jpg') }}"
                                                                    alt="">
                                                            </div>
                                                            <div class="binduz-er-content">
                                                                <div class="binduz-er-meta-item">
                                                                    <div class="binduz-er-meta-categories">
                                                                        <a
                                                                            href="{{ route('course-detail', $course->slug) }}">{{ $course->category->isNotEmpty() ? $course->category->first()->category->name : 'Uncategorized' }}</a>
                                                                    </div>
                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ $course->created_at->format('d F Y') }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="binduz-er-trending-news-list-title">
                                                                    <h4 class="binduz-er-title"><a
                                                                            href="#">{{ $course->heading ?? 'Full-Stack Web Development Course' }}</a>
                                                                    </h4>

                                                                </div>
                                                                <div class="binduz-er-meta-item my-2">

                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class=""></i>Price :
                                                                            {{ $course->course_price ?? '0' }}</span>
                                                                    </div>
                                                                    <div class="">
                                                                        <a
                                                                            href="{{ route('course-detail', $course->slug) }}"  class="btn rounded-lg download-btn">View
                                                                            Course</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div class="col-xl-12 col-lg-12 col-md-6 my-4">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <a class="binduz-er-main-btn"
                                                        href="{{ route('courses-category') }}">Explore All</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="pills-334" role="tabpanel"
                                        aria-labelledby="pills-334-tab">
                                        <div class="row">
                                            @foreach ($latestCourses->take(6) as $course)
                                                <div class="col-xl-4 col-lg-6 col-md-6">
                                                    <div class="binduz-er-main-posts-item">
                                                        <div class="binduz-er-trending-news-list-box">
                                                            <div class="binduz-er-thumb success-story-image">
                                                                <img src="{{ asset($course->image ?? '/assets_frontend/images/default.jpg') }}"
                                                                    alt="">
                                                            </div>
                                                            <div class="binduz-er-content">
                                                                <div class="binduz-er-meta-item">
                                                                    <div class="binduz-er-meta-categories">
                                                                        <a
                                                                            href="{{ route('course-detail', $course->slug) }}">{{ $course->category->isNotEmpty() ? $course->category->first()->category->name : 'Uncategorized' }}</a>
                                                                    </div>
                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ $course->created_at->format('d F Y') }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="binduz-er-trending-news-list-title">
                                                                    <h4 class="binduz-er-title"><a
                                                                            href="#">{{ $course->heading ?? 'Full-Stack Web Development Course' }}</a>
                                                                    </h4>

                                                                </div>
                                                                <div class="binduz-er-meta-item my-2">

                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class=""></i>Price :
                                                                            {{ $course->course_price ?? '0' }}</span>
                                                                    </div>
                                                                    <div class="">
                                                                        <a
                                                                            href="{{ route('course-detail', $course->slug) }}"  class="btn rounded-lg download-btn">View
                                                                            Course</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div class="col-xl-12 col-lg-12 col-md-6 my-4">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <a class="binduz-er-main-btn"
                                                        href="{{ route('courses-category') }}">Explore All</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="binduz-er-trending-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div
                        class="binduz-er-trending-news-topbar d-block d-md-flex justify-content-between align-items-center">
                        <div class="binduz-er-trending-box">
                            <div class="binduz-er-title">
                                <h3 class="binduz-er-title">Resources</h3>
                            </div>
                        </div>

                        <div class="binduz-er-news-tab-btn d-flex justify-content-md-end justify-content-start">
                            <ul class="nav nav-pills " id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" id="pills-113-tab" data-bs-toggle="pill"
                                        href="#pills-113" role="tab" aria-controls="pills-113"
                                        aria-selected="true">Trending</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="pills-224-tab" data-bs-toggle="pill" href="#pills-224"
                                        role="tab" aria-controls="pills-224" aria-selected="false">Popular</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="pills-335-tab" data-bs-toggle="pill" href="#pills-335"
                                        role="tab" aria-controls="pills-335" aria-selected="false">Latest</a>
                                </li>
                                {{-- <li class="nav-item" role="presentation">
                                  <a class="nav-link" id="pills-4-tab" data-bs-toggle="pill" href="#pills-4" role="tab" aria-controls="pills-4" aria-selected="false">Health</a>
                              </li>
                              <li class="nav-item" role="presentation">
                                  <a class="nav-link" id="pills-5-tab" data-bs-toggle="pill" href="#pills-5" role="tab" aria-controls="pills-5" aria-selected="false">Nature</a>
                              </li> --}}
                            </ul>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="binduz-er-trending-news-list">
                                <div class="tab-content mt-50" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-113" role="tabpanel"
                                        aria-labelledby="pills-113-tab">
                                        <div class="row">
                                            @foreach ($trendingResources->take(6) as $resource)
                                                <div class="col-xl-4 col-lg-6 col-md-6">
                                                    <div class="binduz-er-video-post recently-viewed-item">
                                                        <div class="binduz-er-latest-news-item">
                                                            <div class="binduz-er-thumb success-story-image">
                                                                <img src="{{ $resource->image ?? URL::asset('/assets_frontend/images/populer-news-1.jpg') }}"
                                                                    alt="">
                                                            </div>
                                                            <div class="binduz-er-content">
                                                                <div class="binduz-er-meta-item">
                                                                    <div class="binduz-er-meta-categories">
                                                                        <a
                                                                            href="{{ route('resources-detail', $resource->slug) }}">{{ $resource->category->isNotEmpty() ? $resource->category->first()->category->name : 'Technology' }}</a>
                                                                    </div>
                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ date('jS F Y', strtotime($resource->created_at)) }}</span>
                                                                    </div>
                                                                </div>
                                                                <h5 class="binduz-er-title"><a
                                                                        href="{{ route('resources-detail', $resource->slug) }}">{{ $resource->title ?? 'Honoring Asian Pacific American Heritage' }}</a>
                                                                </h5>
                                                            </div>
                                                            <div class="binduz-er-document mt-50">
                                                                @if (!empty($resource->document))
                                                                    <p><strong>Attached Document:</strong></p>

                                                                    @if (auth()->check())
                                                                    <a href="{{ route('resources-detail', $resource->slug) }}"
                                                                        class="btn rounded-lg download-btn">Download
                                                                        Document</a>
                                                                    @else
                                                                        <a href="{{ route('login') }}"
                                                                            class="btn rounded-lg download-btn">Download</a>
                                                                    @endif
                                                                @endif

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div class="col-xl-12 col-lg-12 col-md-6 my-4">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <a class="binduz-er-main-btn"
                                                        href="{{ route('courses-category') }}">Explore All</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-224" role="tabpanel"
                                        aria-labelledby="pills-224-tab">
                                        <div class="row">
                                            @foreach ($popularResources->take(6) as $resource)
                                                <div class="col-xl-4 col-lg-6 col-md-6">
                                                    <div class="binduz-er-video-post recently-viewed-item">
                                                        <div class="binduz-er-latest-news-item">
                                                            <div class="binduz-er-thumb success-story-image">
                                                                <img src="{{ $resource->image ?? URL::asset('/assets_frontend/images/populer-news-1.jpg') }}"
                                                                    alt="">
                                                            </div>
                                                            <div class="binduz-er-content">
                                                                <div class="binduz-er-meta-item">
                                                                    <div class="binduz-er-meta-categories">
                                                                        <a
                                                                            href="{{ route('resources-detail', $resource->slug) }}">{{ $resource->category->isNotEmpty() ? $resource->category->first()->category->name : 'Technology' }}</a>
                                                                    </div>
                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ date('jS F Y', strtotime($resource->created_at)) }}</span>
                                                                    </div>
                                                                </div>
                                                                <h5 class="binduz-er-title"><a
                                                                        href="{{ route('resources-detail', $resource->slug) }}">{{ $resource->title ?? 'Honoring Asian Pacific American Heritage' }}</a>
                                                                </h5>
                                                            </div>
                                                            <div class="binduz-er-document mt-50">
                                                                @if (!empty($resource->document))
                                                                    <p><strong>Attached Document:</strong></p>

                                                                    @if (auth()->check())
                                                                    <a href="{{ route('resources-detail', $resource->slug) }}"
                                                                        class="btn rounded-lg download-btn">Download
                                                                        Document</a>
                                                                    @else
                                                                        <a href="{{ route('login') }}"
                                                                            class="btn rounded-lg download-btn">Download</a>
                                                                    @endif
                                                                @endif

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div class="col-xl-12 col-lg-12 col-md-6 my-4">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <a class="binduz-er-main-btn"
                                                        href="{{ route('courses-category') }}">Explore All</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="pills-335" role="tabpanel"
                                        aria-labelledby="pills-335-tab">
                                        <div class="row">
                                            @foreach ($latestResources->take(6) as $resource)
                                                <div class="col-xl-4 col-lg-6 col-md-6">
                                                    <div class="binduz-er-video-post recently-viewed-item">
                                                        <div class="binduz-er-latest-news-item">
                                                            <div class="binduz-er-thumb success-story-image">
                                                                <img src="{{ $resource->image ?? URL::asset('/assets_frontend/images/populer-news-1.jpg') }}"
                                                                    alt="">
                                                            </div>
                                                            <div class="binduz-er-content">
                                                                <div class="binduz-er-meta-item">
                                                                    <div class="binduz-er-meta-categories">
                                                                        <a
                                                                            href="{{ route('resources-detail', $resource->slug) }}">{{ $resource->category->isNotEmpty() ? $resource->category->first()->category->name : 'Technology' }}</a>
                                                                    </div>
                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ date('jS F Y', strtotime($resource->created_at)) }}</span>
                                                                    </div>
                                                                </div>
                                                                <h5 class="binduz-er-title"><a
                                                                        href="{{ route('resources-detail', $resource->slug) }}">{{ $resource->title ?? 'Honoring Asian Pacific American Heritage' }}</a>
                                                                </h5>
                                                            </div>
                                                            <div class="binduz-er-document mt-50">
                                                                @if (!empty($resource->document))
                                                                    <p><strong>Attached Document:</strong></p>

                                                                    @if (auth()->check())
                                                                    <a href="{{ route('resources-detail', $resource->slug) }}"
                                                                        class="btn rounded-lg download-btn">Download
                                                                        Document</a>
                                                                    @else
                                                                        <a href="{{ route('login') }}"
                                                                            class="btn rounded-lg download-btn">Download</a>
                                                                    @endif
                                                                @endif

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div class="col-xl-12 col-lg-12 col-md-6 my-4">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <a class="binduz-er-main-btn"
                                                        href="{{ route('courses-category') }}">Explore All</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container-fluid ">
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
    <script>
        $(document).ready(function() {
            $('.binduz-er-video-popup').magnificPopup({
                type: 'iframe',
                iframe: {
                    patterns: {
                        youtube: {
                            index: 'youtube.com/',
                            id: function(url) {
                                var match = url.match(/[\\?&]v=([^&#]*)/);
                                return match && match[1] ? match[1] : null;
                            },
                            src: 'https://www.youtube.com/embed/%id%?autoplay=1&rel=0'
                        }
                    }
                }
            });
        });
    </script>
    <!--====== BINDUZ SOCIAL SHARE PART ENDS ======-->
@endsection
