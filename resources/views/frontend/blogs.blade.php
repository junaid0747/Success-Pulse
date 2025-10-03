<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
    <section class="binduz-er-video-post-4-area home-12-video-post pt-60">
        <div class=" container">
            <div class="row">
                <div class=" col-lg-12">

                    <div class="binduz-er-recent-news-box">
                        <div class="binduz-er-recent-news-title">
                            <h3 class="binduz-er-title">Recent Blogs</h3>
                        </div>
                        <div class="row">
                            @foreach ($latestBlogs as $blog)
                                <div class="col-xl-4 col-lg-6 col-md-6">
                                    <div class="binduz-er-main-posts-item">
                                        <div class="binduz-er-trending-news-list-box">
                                            <div class="binduz-er-thumb success-story-image">
                                                <img src="{{ asset($blog->image ?? '/assets_frontend/images/default.jpg') }}"
                                                    alt="">
                                            </div>
                                            <div class="binduz-er-content">
                                                <div class="binduz-er-meta-item">
                                                    <div class="binduz-er-meta-categories">
                                                        <a
                                                            href="{{ route('blog-detail', $blog->slug) }}">{{ $blog->category->isNotEmpty() ? $blog->category->first()->category->name : 'Uncategorized' }}</a>
                                                    </div>
                                                    <div class="binduz-er-meta-date">
                                                        <span><i class="fal fa-calendar-alt"></i>
                                                            {{ $blog->created_at->format('d F Y') }}</span>
                                                    </div>
                                                </div>
                                                <div class="binduz-er-trending-news-list-title">
                                                    <h4 class="binduz-er-title"><a
                                                            href="{{ route('blog-detail', $blog->slug) }}">{{ $blog->title }}</a>
                                                    </h4>
                                                    <p>{!! Str::limit(strip_tags($blog->content), 100) !!}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach


                        </div>


                        {{-- <nav aria-label="Page navigation example">
                            <ul class="pagination">
                                <li class="page-item">
                                    <a class="page-link" href="#" aria-label="Previous">
                                        <span aria-hidden="true"><i class="fal fa-long-arrow-left"></i></span>
                                    </a>
                                </li>
                                <li class="page-item active"><a class="binduz-er-page-link" href="#">01</a></li>
                                <li class="page-item"><a class="binduz-er-page-link" href="#">02</a></li>
                                <li class="page-item"><a class="binduz-er-page-link" href="#">---</a></li>
                                <li class="page-item"><a class="binduz-er-page-link" href="#">10</a></li>
                                <li class="page-item">
                                    <a class="page-link" href="#" aria-label="Next">
                                        <span aria-hidden="true"><i class="fal fa-long-arrow-right"></i></span>
                                    </a>
                                </li>
                            </ul>
                        </nav> --}}
                    </div>
                    <div class="row">
                        <div class=" col-lg-5">
                            <div class="binduz-er-video-post binduz-er-top-news-2-slider mt-40">
                                @foreach ($todayBlogs as $blog)
                                    <div class="binduz-er-latest-news-item">
                                        <div class="binduz-er-thumb">
                                            <img src="{{ $blog->image ?? URL::asset('/assets_frontend/images/top-news-item-1.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="binduz-er-content">
                                            <div class="binduz-er-meta-item">
                                                <div class="binduz-er-meta-categories">
                                                    <a
                                                        href="{{ route('blog-detail', $blog->slug) }}">{{ $blog->category->isNotEmpty() ? $blog->category->first()->category->name : 'Technology' }}</a>
                                                </div>
                                                <div class="binduz-er-meta-date">
                                                    <span><i
                                                            class="fal fa-calendar-alt"></i>{{ date('jS F Y', strtotime($blog->created_at)) }}</span>
                                                </div>
                                            </div>
                                            <h5 class="binduz-er-title"><a
                                                    href="{{ route('blog-detail', $blog->slug) }}">{{ $blog->title ?? '3 ways to find and support eco-friendly places on Maps' }}</a>
                                            </h5>
                                        </div>
                                    </div>
                                @endforeach


                            </div>
                        </div>

                        <div class=" col-lg-7">
                            <div class="binduz-er-top-news-2-item mt-40">
                                <div class="binduz-er-trending-news-item">
                                    @foreach ($blogs->take(1) as $blog)
                                        <div class="binduz-er-trending-news-overlay">
                                            <div class="binduz-er-trending-news-meta">
                                                <div class="binduz-er-meta-categories">
                                                    <a
                                                        href="{{ route('blog-detail', $blog->slug) }}">{{ $blog->category->isNotEmpty() ? $blog->category->first()->category->name : '' }}</a>
                                                </div>
                                                <div class="binduz-er-meta-date">
                                                    <span><i class="fal fa-calendar-alt"></i>
                                                        {{ date('jS F Y', strtotime($blog->created_at)) }}</span>
                                                </div>
                                                <div class="binduz-er-trending-news-title">
                                                    <h3 class="binduz-er-title"><a
                                                            href="{{ route('blog-detail', $blog->slug) }}">{{ $blog->title ?? '' }}</a>
                                                    </h3>
                                                </div>
                                            </div>
                                            <div class="binduz-er-news-share">
                                                <a href="#"><i class="fal fa-share"></i></a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class=" col-lg-4">
                            <div class="binduz-er-video-post-box">
                                <div class="binduz-er-video-post-title">
                                    <h3 class="binduz-er-title">Today's Blog Video</h3>
                                </div>
                                <div class="binduz-er-video-post">
                                    <div class="binduz-er-video-post">
                                        @foreach ($todayBlogs->take(2) as $blog)
                                            @php
                                                // Extract video ID
                                                $videoId = '';
                                                if (strpos($blog->video_link, 'watch?v=') !== false) {
                                                    parse_str(
                                                        parse_url($blog->video_link, PHP_URL_QUERY),
                                                        $queryParams,
                                                    );
                                                    $videoId = $queryParams['v'] ?? '';
                                                } elseif (strpos($blog->video_link, 'youtu.be/') !== false) {
                                                    $videoId = basename(parse_url($blog->video_link, PHP_URL_PATH));
                                                }

                                            @endphp
                                            <div class="binduz-er-latest-news-item">
                                                <div class="binduz-er-thumb">
                                                    <img src="{{ $blog->image ?? URL::asset('/assets_frontend/images/default-thumbnail.jpg') }}"
                                                        alt="">
                                                    <div class="binduz-er-play">
                                                        <a href="https://www.youtube.com/watch?v={{ $videoId }}"
                                                            class="binduz-er-video-popup"
                                                            data-video-id="{{ $videoId }}">
                                                            <i class="fas fa-play"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="binduz-er-content">
                                                    <div class="binduz-er-meta-item">
                                                        <div class="binduz-er-meta-date">
                                                            <span><i
                                                                    class="fal fa-calendar-alt"></i>{{ $blog->created_at->format('d M Y') }}</span>
                                                        </div>
                                                    </div>
                                                    <h5 class="binduz-er-title"><a
                                                            href="{{ route('blog-detail', $blog->slug) }}">{{ $blog->title }}</a>
                                                    </h5>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class=" col-lg-8">
                            <div class="binduz-er-video-post-box">
                                <div class="binduz-er-trending-video-news-title">
                                    <h3 class="binduz-er-title">Trending Blog</h3>
                                </div>
                                <div class="tab-content" id="pills-tabContent-2">

                                    @if (isset($trendingBlogs[0]))
                                        <div class="tab-pane fade show active" id="pills-item-1" role="tabpanel"
                                            @php
// Extract video ID
                                            $videoId = '';
                                            if (strpos($trendingBlogs[0]->video_link, 'watch?v=') !== false) {
                                                parse_str(
                                                    parse_url($trendingBlogs[0]->video_link, PHP_URL_QUERY),
                                                    $queryParams,
                                                );
                                                $videoId = $queryParams['v'] ?? '';
                                            } elseif (strpos($trendingBlogs[0]->video_link, 'youtu.be/') !== false) {
                                                $videoId = basename(parse_url($trendingBlogs[0]->video_link, PHP_URL_PATH));
                                            } @endphp
                                            aria-labelledby="pills-item-1-tab">
                                            <div class="binduz-er-trending-video-play-news">
                                                <div class="binduz-er-top-news-2-item">
                                                    <div class="binduz-er-trending-news-item mb-30"
                                                        style="background-image: url('{{ asset($trendingBlogs[0]->image) }}');">
                                                        <div class="binduz-er-trending-news-overlay">
                                                            <div class="binduz-er-trending-news-meta">
                                                                <div class="binduz-er-meta-categories">
                                                                    <a
                                                                        href="{{ route('blog-detail', $trendingBlogs[0]->slug) }}">{{ $trendingBlogs[0]->category->isNotEmpty() ? $trendingBlogs[0]->category->first()->category->name : 'Technology' }}</a>
                                                                </div>
                                                                <div class="binduz-er-meta-date">
                                                                    <span><i
                                                                            class="fal fa-calendar-alt"></i>{{ date('jS F Y', strtotime($trendingBlogs[0]->created_at)) }}</span>
                                                                </div>
                                                                <div class="binduz-er-trending-news-title">
                                                                    <h3 class="binduz-er-title"><a
                                                                            href="{{ route('blog-detail', $trendingBlogs[0]->slug) }}">{{ $trendingBlogs[0]->title ?? 'Spring Fashion Show at the University of Michigan Has Started.' }}</a>
                                                                    </h3>
                                                                </div>

                                                            </div>
                                                            <div class="binduz-er-trending-play">

                                                                <a href="https://www.youtube.com/watch?v={{ $videoId }}"
                                                                    class="binduz-er-video-popup"
                                                                    data-video-id="{{ $videoId }}">
                                                                    <i class="fas fa-play"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    @if (isset($trendingBlogs[1]))
                                        <div class="tab-pane fade" id="pills-item-2" role="tabpanel"
                                            aria-labelledby="pills-item-2-tab">
                                            @php
                                                // Extract video ID
                                                $videoId = '';
                                                if (strpos($trendingBlogs[1]->video_link, 'watch?v=') !== false) {
                                                    parse_str(
                                                        parse_url($trendingBlogs[1]->video_link, PHP_URL_QUERY),
                                                        $queryParams,
                                                    );
                                                    $videoId = $queryParams['v'] ?? '';
                                                } elseif (
                                                    strpos($trendingBlogs[1]->video_link, 'youtu.be/') !== false
                                                ) {
                                                    $videoId = basename(
                                                        parse_url($trendingBlogs[1]->video_link, PHP_URL_PATH),
                                                    );
                                                }

                                            @endphp
                                            <div class="binduz-er-trending-video-play-news">
                                                <div class="binduz-er-top-news-2-item">
                                                    <div class="binduz-er-trending-news-item  item-2 mb-30"
                                                        style="background-image: url('{{ asset($trendingBlogs[1]->image) }}');">
                                                        <div class="binduz-er-trending-news-overlay">
                                                            <div class="binduz-er-trending-news-meta">
                                                                <div class="binduz-er-meta-categories">
                                                                    <a
                                                                        href="{{ route('blog-detail', $trendingBlogs[1]->slug) }}">{{ $trendingBlogs[1]->category->isNotEmpty() ? $trendingBlogs[1]->category->first()->category->name : 'Technology' }}</a>
                                                                </div>
                                                                <div class="binduz-er-meta-date">
                                                                    <span><i
                                                                            class="fal fa-calendar-alt"></i>{{ date('jS F Y', strtotime($trendingBlogs[1]->created_at)) }}</span>
                                                                </div>
                                                                <div class="binduz-er-trending-news-title">
                                                                    <h3 class="binduz-er-title"><a
                                                                            href="{{ route('blog-detail', $trendingBlogs[1]->slug) }}">{{ $trendingBlogs[1]->title ?? 'Spring Fashion Show at the University of Michigan Has Started.' }}</a>
                                                                    </h3>
                                                                </div>

                                                            </div>
                                                            <div class="binduz-er-trending-play">
                                                                <a href="https://www.youtube.com/watch?v={{ $videoId }}"
                                                                    class="binduz-er-video-popup"
                                                                    data-video-id="{{ $videoId }}">
                                                                    <i class="fas fa-play"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    @if (isset($trendingBlogs[2]))
                                        <div class="tab-pane fade" id="pills-item-3" role="tabpanel"
                                            aria-labelledby="pills-item-3-tab">
                                            @php
                                                // Extract video ID
                                                $videoId = '';
                                                if (strpos($trendingBlogs[2]->video_link, 'watch?v=') !== false) {
                                                    parse_str(
                                                        parse_url($trendingBlogs[2]->video_link, PHP_URL_QUERY),
                                                        $queryParams,
                                                    );
                                                    $videoId = $queryParams['v'] ?? '';
                                                } elseif (
                                                    strpos($trendingBlogs[2]->video_link, 'youtu.be/') !== false
                                                ) {
                                                    $videoId = basename(
                                                        parse_url($trendingBlogs[2]->video_link, PHP_URL_PATH),
                                                    );
                                                }

                                            @endphp
                                            <div class="binduz-er-trending-video-play-news">
                                                <div class="binduz-er-top-news-2-item">
                                                    <div class="binduz-er-trending-news-item  item-3 mb-30"
                                                        style="background-image: url('{{ asset($trendingBlogs[2]->image) }}');">
                                                        <div class="binduz-er-trending-news-overlay">
                                                            <div class="binduz-er-trending-news-meta">
                                                                <div class="binduz-er-meta-categories">
                                                                    <a
                                                                        href="{{ route('blog-detail', $trendingBlogs[2]->slug) }}">{{ $trendingBlogs[2]->category->isNotEmpty() ? $trendingBlogs[2]->category->first()->category->name : 'Technology' }}</a>
                                                                </div>
                                                                <div class="binduz-er-meta-date">
                                                                    <span><i
                                                                            class="fal fa-calendar-alt"></i>{{ date('jS F Y', strtotime($trendingBlogs[2]->created_at)) }}</span>
                                                                </div>
                                                                <div class="binduz-er-trending-news-title">
                                                                    <h3 class="binduz-er-title"><a
                                                                            href="{{ route('blog-detail', $trendingBlogs[2]->slug) }}">{{ $trendingBlogs[2]->title ?? 'Spring Fashion Show at the University of Michigan Has Started.' }}</a>
                                                                    </h3>
                                                                </div>

                                                            </div>
                                                            <div class="binduz-er-trending-play">
                                                                <a href="https://www.youtube.com/watch?v={{ $videoId }}"
                                                                    class="binduz-er-video-popup"
                                                                    data-video-id="{{ $videoId }}">
                                                                    <i class="fas fa-play"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <div class="binduz-er-trending-video-thumbs">
                                    <ul class="nav nav-pills" id="pills-tab-trending" role="tablist">
                                        @if (isset($trendingBlogs[0]))
                                            <li class="nav-item hero-portal-images" role="presentation">
                                                <button class="nav-link active" id="pills-item-1-tab"
                                                    data-bs-toggle="pill" data-bs-target="#pills-item-1" type="button"
                                                    role="tab" aria-controls="pills-item-1" aria-selected="true"><img
                                                        src="{{ $trendingBlogs[0]->image ?? URL::asset('/assets_frontend/images/trending-news-item-1.jpg') }}"
                                                        alt=""></button>
                                            </li>
                                        @endif
                                        @if (isset($trendingBlogs[1]))
                                            <li class="nav-item hero-portal-images" role="presentation">
                                                <button class="nav-link" id="pills-item-2-tab" data-bs-toggle="pill"
                                                    data-bs-target="#pills-item-2" type="button" role="tab"
                                                    aria-controls="pills-item-2" aria-selected="false"><img
                                                        src="{{ $trendingBlogs[1]->image ?? URL::asset('/assets_frontend/images/trending-news-item-2.jpg') }}"
                                                        alt=""></button>
                                            </li>
                                        @endif
                                        @if (isset($trendingBlogs[2]))
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="pills-item-3-tab" data-bs-toggle="pill"
                                                    data-bs-target="#pills-item-3" type="button" role="tab"
                                                    aria-controls="pills-item-3" aria-selected="false"><img
                                                        src="{{ $trendingBlogs[2]->image ?? URL::asset('/assets_frontend/images/trending-news-item-3.jpg') }}"
                                                        alt=""></button>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="binduz-er-footer-add pt-35">
                        <div class="binduz-er-footer-add-item text-center">
                            <span class="mb-10 d-inline-block">ADVERTISEMENT</span>
                            <img src="{{ URL::asset('/assets_frontend/images/space-bg-4.jpg') }}" alt="">
                        </div>
                    </div>




                </div>

            </div>
        </div>
    </section>

    <!--====== BINDUZ VIDEO POST 4 PART ENDS ======-->

    <!--====== BINDUZ TRENDING NEWS BOX PART START ======-->

    <section class="binduz-er-trending-news-box-area pb-40">
        <div class=" container">
            <div class="row">
                <div class="col-lg-12 mt-5">
                    <div class="category-nav text-center">
                        @foreach ($categories as $category)
                            <a class="category" data-id="{{ $category->id }}">{{ $category->name }}</a>
                        @endforeach
                    </div>

                    <div class="subcategory-wrapper">
                        <button class="scroll-left bg-white">&#10094;</button>
                        <div class="subcategory-container d-flex justify-content-start" id="subcategory-list">
                            <!-- Subcategories will be loaded dynamically -->
                        </div>
                        <button class="scroll-right">&#10095;</button>
                    </div>
                </div>
                <div class=" col-lg-9">
                    <div class="binduz-er-trending-news-box">
                        <div
                            class="binduz-er-trending-news-topbar d-block d-md-flex justify-content-between align-items-center">
                            <h3 class="binduz-er-title">Blogs</h3>
                            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" id="pills-1-tab" data-bs-toggle="pill" href="#pills-1"
                                        role="tab" aria-controls="pills-1" aria-selected="true">All</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="pills-2-tab" data-bs-toggle="pill" href="#pills-2"
                                        role="tab" aria-controls="pills-2" aria-selected="false">Popular</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="pills-3-tab" data-bs-toggle="pill" href="#pills-3"
                                        role="tab" aria-controls="pills-3" aria-selected="false">Latest</a>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-1" role="tabpanel"
                                aria-labelledby="pills-1-tab">
                                <div class="row" id="blogs-list">
                                    @foreach ($blogs as $blog)
                                        <div class=" col-lg-3 col-md-6">
                                            <div class="binduz-er-video-post binduz-er-recently-viewed-item">
                                                <div class="binduz-er-latest-news-item">
                                                    <div class="binduz-er-thumb success-story-image">
                                                        <img src="{{ $blog->image ?? URL::asset('/assets_frontend/images/trending-today-thumb-1.png') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="binduz-er-content">
                                                        <div class="binduz-er-meta-item">
                                                            <div class="binduz-er-meta-categories">
                                                                <a
                                                                    href="{{ route('blog-detail', $blog->slug) }}">{{ $blog->category->isNotEmpty() ? $blog->category->first()->category->name : 'Technology' }}</a>
                                                            </div>
                                                            <div class="binduz-er-meta-date">
                                                                <span><i
                                                                        class="fal fa-calendar-alt"></i>{{ date('jS F Y', strtotime($blog->created_at)) }}</span>
                                                            </div>
                                                        </div>
                                                        <h5 class="binduz-er-title"><a
                                                                href="{{ route('blog-detail', $blog->slug) }}">{{ $blog->title ?? 'Technology' }}</a>
                                                        </h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-2" role="tabpanel" aria-labelledby="pills-2-tab">
                                <div class="row">
                                    @foreach ($popularBlogs as $blog)
                                        <div class=" col-lg-3 col-md-6">
                                            <div class="binduz-er-video-post binduz-er-recently-viewed-item">
                                                <div class="binduz-er-latest-news-item">
                                                    <div class="binduz-er-thumb success-story-image">
                                                        <img src="{{ $blog->image ?? URL::asset('/assets_frontend/images/trending-today-thumb-1.png') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="binduz-er-content">
                                                        <div class="binduz-er-meta-item">
                                                            <div class="binduz-er-meta-categories">
                                                                <a
                                                                    href="{{ route('blog-detail', $blog->slug) }}">{{ $blog->category->isNotEmpty() ? $blog->category->first()->category->name : 'Technology' }}</a>
                                                            </div>
                                                            <div class="binduz-er-meta-date">
                                                                <span><i
                                                                        class="fal fa-calendar-alt"></i>{{ date('jS F Y', strtotime($blog->created_at)) }}</span>
                                                            </div>
                                                        </div>
                                                        <h5 class="binduz-er-title"><a
                                                                href="{{ route('blog-detail', $blog->slug) }}">{{ $blog->title ?? 'Technology' }}</a>
                                                        </h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-3" role="tabpanel" aria-labelledby="pills-3-tab">
                                <div class="row">
                                    @foreach ($latestBlogs as $blog)
                                        <div class=" col-lg-3 col-md-6">
                                            <div class="binduz-er-video-post binduz-er-recently-viewed-item">
                                                <div class="binduz-er-latest-news-item">
                                                    <div class="binduz-er-thumb success-story-image">
                                                        <img src="{{ $blog->image ?? URL::asset('/assets_frontend/images/trending-today-thumb-1.png') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="binduz-er-content">
                                                        <div class="binduz-er-meta-item">
                                                            <div class="binduz-er-meta-categories">
                                                                <a
                                                                    href="{{ route('blog-detail', $blog->slug) }}">{{ $blog->category->isNotEmpty() ? $blog->category->first()->category->name : 'Technology' }}</a>
                                                            </div>
                                                            <div class="binduz-er-meta-date">
                                                                <span><i
                                                                        class="fal fa-calendar-alt"></i>{{ date('jS F Y', strtotime($blog->created_at)) }}</span>
                                                            </div>
                                                        </div>
                                                        <h5 class="binduz-er-title"><a
                                                                href="{{ route('blog-detail', $blog->slug) }}">{{ $blog->title ?? 'Technology' }}</a>
                                                        </h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="  col-lg-3">
                    <nav class="navbar navbar-expand-lg">
                        <ul class="navbar-nav m-auto">

                            <li class="nav-item">
                                <div class="binduz-er-sidebar-categories">
                                    <div class="binduz-er-sidebar-title">
                                        <a class="nav-link">
                                            <h4 class="binduz-er-title">Regional</h4>
                                            <i class="fa fa-angle-down"></i>
                                        </a>
                                    </div>
                                </div>
                                <ul class="sub-menu">
                                    <li><a href="javascript:void(0);" class="region-filter"
                                        data-region="All">All</a></li>
                                    <li><a href="javascript:void(0);" class="region-filter"
                                            data-region="North America">North America</a></li>
                                    <li><a href="javascript:void(0);" class="region-filter"
                                            data-region="Europe">Europe</a></li>
                                    <li><a href="javascript:void(0);" class="region-filter" data-region="Asia">Asia</a>
                                    </li>
                                    <li><a href="javascript:void(0);" class="region-filter"
                                            data-region="Africa">Africa</a></li>
                                    <li><a href="javascript:void(0);" class="region-filter"
                                            data-region="South America">South America</a></li>
                                </ul>

                            </li>

                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!--====== BINDUZ TRENDING NEWS BOX PART ENDS ======-->
    <script>
        $(document).ready(function() {
            // Set the first category as active and load its subcategories
            $(".category").first().addClass("active");
            let firstCategoryId = $(".category").first().data("id");
            loadSubcategories(firstCategoryId);

            // Handle category click (loads subcategories)
            $(".category").click(function() {
                $(".category").removeClass("active");
                $(this).addClass("active");

                let categoryId = $(this).data("id");
                loadSubcategories(categoryId);
            });

            // Load subcategories dynamically
            function loadSubcategories(categoryId) {
                $.ajax({
                    url: "/subcategories/" + categoryId,
                    type: "GET",
                    success: function(response) {
                        let subcategoryList = $("#subcategory-list");
                        subcategoryList.empty();

                        response.forEach(subcat => {
                            subcategoryList.append(`
                        <a href="javascript:void(0);" class="subcategory-filter btn mx-2 rounded-pill subcategory"
                           data-subcategory-id="${subcat.id}">
                            ${subcat.name}
                        </a>
                    `);
                        });

                        // Auto-load the first subcategory's blogs (if exists)
                        if (response.length > 0) {
                            loadBlogs({
                                subcategory_id: response[0].id
                            });
                        }
                    }
                });
            }

            // Handle subcategory click (filters blogs)
            $(document).on("click", ".subcategory-filter", function() {
                $(".subcategory-filter").removeClass("btn-dark text-white active").addClass(
                    "btn-outline-dark");
                $(this).addClass("btn-dark text-white active");

                let subcategoryId = $(this).data("subcategory-id");
                loadBlogs({
                    subcategory_id: subcategoryId
                });
            });

            // Handle region click (filters blogs by region)
            $(document).on("click", ".region-filter", function() {
                let region = $(this).data("region");
                loadBlogs({
                    region: region
                });
            });

            // Format date function (matches Laravel's `date('jS F Y')` format)
            function formatDate(dateString) {
                let options = {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                };
                return new Date(dateString).toLocaleDateString('en-US', options);
            }

            // Load blogs dynamically based on subcategory or region
            function loadBlogs(filter) {
                let url = "/blogs";

                if (filter.subcategory_id) {
                    url += "?subcategory_id=" + filter.subcategory_id;
                } else if (filter.region) {
                    url += "?region=" + encodeURIComponent(filter.region);
                }

                $.ajax({
                    url: url,
                    type: "GET",
                    success: function(response) {
                        let blogList = $("#blogs-list");
                        blogList.empty();

                        response.blogs.forEach(blog => {
                            blogList.append(`
                        <div class="col-lg-3 col-md-6">
                            <div class="binduz-er-video-post binduz-er-recently-viewed-item">
                                <div class="binduz-er-latest-news-item">
                                    <div class="binduz-er-thumb success-story-image">
                                        <img src="${blog.image ? blog.image : '/assets_frontend/images/populer-news-1.jpg'}" alt="">
                                    </div>
                                    <div class="binduz-er-content">
                                        <div class="binduz-er-meta-item">
                                            <div class="binduz-er-meta-categories">
                                                <a href="/blog-detail/${blog.slug}">${blog.category.name ? blog.category.name : 'Technology'}</a>
                                            </div>
                                            <div class="binduz-er-meta-date">
                                                <span><i class="fal fa-calendar-alt"></i> ${formatDate(blog.created_at)}</span>
                                            </div>
                                        </div>
                                        <h5 class="binduz-er-title">
                                            <a href="/blog-detail/${blog.slug}">${blog.title ? blog.title : 'Honoring Asian Pacific American Heritage'}</a>
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `);
                        });
                    }
                });
            }
        });
    </script>
@endsection
