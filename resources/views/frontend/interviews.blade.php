<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
    <div class="binduz-er-blog-bg-area d-flex justify-content-center align-items-center">
        <div class="container">
            <div class="row d-flex justify-content-center align-items-center" style="min-height: 100vh; text-align: center;">
                <div class="col-12">
                    <h1 class="text-white">
                       {{$interviewsPageSetting->heading ?? ' Interviews'}}
                    </h1>
                    <p class="text-white">{{ $interviewsPageSetting->description ?? 'This is a interviews page' }}</p>
                </div>
            </div>
        </div>
    </div>

    <section class="binduz-er-video-post-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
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
                <div class="col-lg-6">
                    <div class="binduz-er-video-post-topbar">
                        <div class="binduz-er-video-post-title">
                            <h3 class="binduz-er-title">Interviews</h3>
                        </div>
                    </div>
                </div>
                <div class="  col-lg-3">
                    <div class="binduz-er-video-post-tab">
                        <ul class="nav nav-pills justify-content-lg-end justify-content-start" id="pills-tab-2"
                            role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="pills-21-tab" data-bs-toggle="pill" href="#pills-21"
                                    role="tab" aria-controls="pills-21" aria-selected="true">All</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-22-tab" data-bs-toggle="pill" href="#pills-22" role="tab"
                                    aria-controls="pills-22" aria-selected="false">Popular</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-23-tab" data-bs-toggle="pill" href="#pills-23" role="tab"
                                    aria-controls="pills-23" aria-selected="false">Latest</a>
                            </li>
                        </ul>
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

            <div class="tab-content" id="pills-tabContent-2">
                <div class="tab-pane fade show active" id="pills-21" role="tabpanel" aria-labelledby="pills-21-tab">
                    <div class="row" id="interview-list">
                        @foreach ($interviews as $index => $interview)

                            @php
                                // Extract YouTube Video ID
                                $videoId = '';
                                if (strpos($interview->video_link, 'watch?v=') !== false) {
                                    parse_str(parse_url($interview->video_link, PHP_URL_QUERY), $queryParams);
                                    $videoId = $queryParams['v'] ?? '';
                                } elseif (strpos($interview->video_link, 'youtu.be/') !== false) {
                                    $videoId = basename(parse_url($interview->video_link, PHP_URL_PATH));
                                }
                            @endphp
                            <div class="col-lg-3 col-md-6 interview-item"
                                data-subcategory-id="{{  $interview->category->isNotEmpty() ? $interview->category->first()->category->name : 0}}">

                                <div class="binduz-er-video-post-item">
                                    <div class="binduz-er-trending-news-list-box {{ $index == 1 ? 'main-item' : '' }}">
                                        <div class="binduz-er-thumb success-story-image">
                                            <img src="{{ $interview->image ?? asset('/assets_frontend/images/video-post-thumb-1.png') }}"
                                                alt="">
                                            <div class="binduz-er-play">
                                                <a href="https://www.youtube.com/watch?v={{ $videoId }}"
                                                    class="binduz-er-video-popup">
                                                    <i class="fas fa-play"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="binduz-er-content">
                                            <div class="binduz-er-meta-item">
                                                <div class="binduz-er-meta-categories">
                                                    <a href="{{ route('interview-detail', $interview->slug) }}">
                                                        {{ $interview->category->isNotEmpty() ? $interview->category->first()->category->name : 'Interview' }}
                                                    </a>
                                                </div>
                                                <div class="binduz-er-meta-date">
                                                    <span><i class="fal fa-calendar-alt"></i>
                                                        {{ date('jS F Y', strtotime($interview->created_at)) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="binduz-er-trending-news-list-title">
                                                <h4 class="binduz-er-title">
                                                    <a href="{{ route('interview-detail', $interview->slug) }}">
                                                        {{ $interview->title }}
                                                    </a>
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
                            @endphp

                            <div class="col-lg-3 col-md-6 order-lg-1 order-1">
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
                                                    <a
                                                        href="{{ route('interview-detail', $interview->slug) }}">Interview</a>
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

                            @endphp

                            <div class="col-lg-3 col-md-6 order-lg-1 order-1">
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
                                                    <a
                                                        href="{{ route('interview-detail', $interview->slug) }}">Interview</a>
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

    <!--====== BINDUZ FEATURED PART START ======-->

    <section class="binduz-er-featured-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="binduz-er-featured-slider mt-30">
                        <div class="binduz-er-featured-title">
                            <h3 class="binduz-er-title">Regional</h3>
                        </div>
                        <div class="binduz-er-featured-slider-item">
                            @foreach ($allInterviews as $regional)
                                <div class="binduz-er-trending-news-list-box">
                                    <div class="binduz-er-thumb success-story-image">
                                        <img src="{{ $regional->image ?? URL::asset('/assets_frontend/images/feature-news-thuimb.jpg') }}"
                                            alt="">
                                    </div>
                                    <div class="binduz-er-content">
                                        <div class="binduz-er-meta-item">
                                            <div class="binduz-er-meta-categories">
                                                <a
                                                    href="{{ route('interview-detail', $regional->slug) }}">{{ $regional->region ?? 'Technology' }}</a>
                                            </div>
                                            <div class="binduz-er-meta-date">
                                                <span><i class="fal fa-calendar-alt"></i>
                                                    {{ date('jS F Y', strtotime($regional->created_at)) }}</span>
                                            </div>
                                        </div>
                                        <div class="binduz-er-trending-news-list-title">
                                            <h4 class="binduz-er-title"><a
                                                    href="{{ route('interview-detail', $regional->slug) }}">{{ $regional->title ?? '' }}</a>
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="binduz-er-featured-slider mt-30">
                        <div class="binduz-er-featured-title">
                            <h3 class="binduz-er-title">Category</h3>
                        </div>
                        <div class="binduz-er-featured-slider-item">
                            @foreach ($allInterviews as $interview)
                                <div class="binduz-er-trending-news-list-box">
                                    <div class="binduz-er-thumb success-story-image">
                                        <img src="{{ $interview->image ?? URL::asset('/assets_frontend/images/feature-news-thuimb.jpg') }}"
                                            alt="">
                                    </div>
                                    <div class="binduz-er-content">
                                        <div class="binduz-er-meta-item">
                                            <div class="binduz-er-meta-categories">
                                                <a
                                                    href="{{ route('interview-detail', $interview->slug) }}">{{ $interview->category->isNotEmpty() ? $interview->category->first()->category->name : 'Technology' }}</a>
                                            </div>
                                            <div class="binduz-er-meta-date">
                                                <span><i class="fal fa-calendar-alt"></i>
                                                    {{ date('jS F Y', strtotime($interview->created_at)) }}</span>
                                            </div>
                                        </div>
                                        <div class="binduz-er-trending-news-list-title">
                                            <h4 class="binduz-er-title"><a
                                                    href="{{ route('interview-detail', $interview->slug) }}">{{ $interview->title ?? '' }}</a>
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
    </section>
    {{-- <script>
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

            // Handle region click (filters blogs by region)
            $(document).on("click", ".region-filter", function() {
                let region = $(this).data("region");
                loadInterviews({
                    region: region
                });
            });

            function formatDate(dateString) {
                let options = {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                };
                return new Date(dateString).toLocaleDateString('en-US', options);
            }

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
                        <a href="javascript:void(0);"
                           class="subcategory-filter btn mx-2 rounded-pill subcategory"
                           data-subcategory-id="${subcat.slug}">
                            ${subcat.name}
                        </a>
                    `);
                        });

                        // Auto-load the first subcategory's interviews (if exists)
                        if (response.length > 0) {
                            loadInterviews(response[0].id);
                        }
                    }
                });
            }

            // Handle subcategory click (filters interviews)
            $(document).on("click", ".subcategory-filter", function() {
                $(".subcategory-filter").removeClass("btn-dark text-white active").addClass(
                    "btn-outline-dark");
                $(this).addClass("btn-dark text-white active");

                let subcategoryId = $(this).data("subcategory-id");
                loadInterviews(subcategoryId);
            });

            // Load interviews dynamically
            function loadInterviews(subcategoryId) {

                $.ajax({
                    url: "/interviews?subcategory_id=" + subcategoryId,
                    type: "GET",
                    success: function(response) {
                        let interviewList = $("#interview-list");
                        interviewList.empty();

                        response.interviews.forEach(interview => {
                            interviewList.append(`
                        <div class="col-lg-3 col-md-6 interview-item" data-subcategory-id="${interview.subcategory_id}">
                            <div class="binduz-er-video-post-item">
                                <div class="binduz-er-trending-news-list-box">
                                    <div class="binduz-er-thumb success-story-image">
                                        <img src="${interview.image}" alt="">
                                        <div class="binduz-er-play">
                                            <a href="https://www.youtube.com/watch?v=${interview.videoId}" class="binduz-er-video-popup">
                                                <i class="fas fa-play"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="binduz-er-content">
                                        <div class="binduz-er-meta-item">
                                            <div class="binduz-er-meta-categories">
                                                <a href="/interview-detail/${interview.slug}">
                                                    ${interview.category.name}
                                                </a>
                                            </div>
                                            <div class="binduz-er-meta-date">
                                                <span><i class="fal fa-calendar-alt"></i> ${formatDate(interview.created_at)}</span>
                                            </div>
                                        </div>
                                        <div class="binduz-er-trending-news-list-title">
                                            <h4 class="binduz-er-title">
                                                <a href="/interview-detail/${interview.slug}">
                                                    ${interview.title}
                                                </a>
                                            </h4>
                                        </div>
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
    </script> --}}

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
                        loadInterviews({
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
            loadInterviews({
                subcategory_id: subcategoryId
            });
        });

        // Handle region click (filters blogs by region)
        $(document).on("click", ".region-filter", function() {
            let region = $(this).data("region");
            loadInterviews({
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
        function loadInterviews(filter) {
            let url = "/interviews";

            if (filter.subcategory_id) {
                url += "?subcategory_id=" + filter.subcategory_id;
            } else if (filter.region) {
                url += "?region=" + encodeURIComponent(filter.region);
            }

            $.ajax({
                url: url,
                type: "GET",
                success: function(response) {
                        let interviewList = $("#interview-list");
                        interviewList.empty();

                        response.interviews.forEach(interview => {
                            interviewList.append(`
                        <div class="col-lg-3 col-md-6 interview-item" data-subcategory-id="${interview.subcategory_id}">
                            <div class="binduz-er-video-post-item">
                                <div class="binduz-er-trending-news-list-box">
                                    <div class="binduz-er-thumb success-story-image">
                                        <img src="${interview.image}" alt="">
                                        <div class="binduz-er-play">
                                            <a href="https://www.youtube.com/watch?v=${interview.videoId}" class="binduz-er-video-popup">
                                                <i class="fas fa-play"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="binduz-er-content">
                                        <div class="binduz-er-meta-item">
                                            <div class="binduz-er-meta-categories">
                                                <a href="/interview-detail/${interview.slug}">
                                                    ${interview.category?.[0]?.category?.name ?? 'Technology'}
                                                </a>
                                            </div>
                                            <div class="binduz-er-meta-date">
                                                <span><i class="fal fa-calendar-alt"></i> ${formatDate(interview.created_at)}</span>
                                            </div>
                                        </div>
                                        <div class="binduz-er-trending-news-list-title">
                                            <h4 class="binduz-er-title">
                                                <a href="/interview-detail/${interview.slug}">
                                                    ${interview.title}
                                                </a>
                                            </h4>
                                        </div>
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
