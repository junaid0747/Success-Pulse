<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
    <!--====== BINDUZ EDITORS PACK WHITE PART START ======-->

    @if (isset($successStories[0]))
        <section class="binduz-er-editors-pack-white-area mt-80">
            <div class=" container">
                <div class="row g-0 align-items-center">
                    <div class=" col-lg-9">
                        <div class="binduz-er-editors-pack-thumb">
                            <img src="{{ URL::asset('/assets_frontend/images/editors-pack-thumb.jpg') }}" alt="">
                        </div>
                    </div>
                    <div class=" col-lg-3">
                        <div class="binduz-er-editors-pack-content text-break">
                            <div class="binduz-er-meta-item">
                                <div class="binduz-er-meta-categories">
                                    <a
                                        href="#">{{ $successStories[0]->category->isNotEmpty() ? $successStories[0]->category->first()->category->name : 'Technology' }}</a>
                                </div>
                                <div class="binduz-er-meta-date">
                                    <span><i class="fal fa-calendar-alt"></i> 24th February 2020</span>
                                </div>
                            </div>
                            <h4 class="binduz-er-title"><a
                                    href="#">{{ $successStories[0]->title ?? 'Success Stories' }}</a></h4>
                            <div class="binduz-er-meta-author">
                                <div class="binduz-er-author">
                                    <img src="{{ URL::asset('/assets_frontend/images/user-2.png') }}" alt="">
                                    <span>By <span>Rosalina D.</span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif


    <!--====== BINDUZ EDITORS PACK WHITE PART ENDS ======-->

    <!--====== BINDUZ FEATURED PART START ======-->

    <section class="binduz-er-featured-2-area pt-30 pb-60">
        <div class=" container">
            <div class="row">
                <div class=" col-lg-4">
                    <div class="binduz-er-featured-title">
                        <h4 class="binduz-er-title">All</h4>
                    </div>
                    <div class="binduz-er-featured-slider-2">
                        @foreach ($successStories as $successStory)
                            @php
                                $videoId = '';
                                if (strpos($successStory->video_link, 'watch?v=') !== false) {
                                    parse_str(parse_url($successStory->video_link, PHP_URL_QUERY), $queryParams);
                                    $videoId = $queryParams['v'] ?? '';
                                } elseif (strpos($successStory->video_link, 'youtu.be/') !== false) {
                                    $videoId = basename(parse_url($successStory->video_link, PHP_URL_PATH));
                                }
                            @endphp

                            <div class="binduz-er-featured-item">
                                <div class="binduz-er-thumb success-story-image">
                                    <img src="{{ $successStory->video_thumbnail ?? URL::asset('/assets_frontend/images/featured-item-1.jpg') }}"
                                        alt="">
                                    <div class="binduz-er-icon">
                                        <a href="#test-popup-{{ $loop->index }}" class="binduz-er-newsr-popup-audio">
                                            <i class="fal fa-play"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="binduz-er-content">
                                    <h4 class="binduz-er-title"><a
                                            href="{{ route('success-stories-detail', $successStory->slug) }}">{{ $successStory->title ?? 'El productor Peter CottonTale captura el 2020 en una canción' }}</a>
                                    </h4>
                                    <div id="test-popup-{{ $loop->index }}" class="binduz-er-newsr-white-popup  mfp-hide">
                                        <iframe width="1280" height="720"
                                            src="https://www.youtube.com/embed/{{ $videoId }}"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowfullscreen>
                                        </iframe>
                                    </div>
                                </div>
                            </div>
                        @endforeach


                    </div>
                </div>
                @if ($todaySuccessStories->isNotEmpty())
                    <div class="col-lg-4">
                        <div class="binduz-er-featured-title">
                            <h4 class="binduz-er-title">Today</h4>
                        </div>
                        <div class="binduz-er-featured-slider-2">
                            @foreach ($todaySuccessStories as $successStory)
                                @php
                                    $videoId = '';
                                    if (strpos($successStory->video_link, 'watch?v=') !== false) {
                                        parse_str(parse_url($successStory->video_link, PHP_URL_QUERY), $queryParams);
                                        $videoId = $queryParams['v'] ?? '';
                                    } elseif (strpos($successStory->video_link, 'youtu.be/') !== false) {
                                        $videoId = basename(parse_url($successStory->video_link, PHP_URL_PATH));
                                    }
                                @endphp
                                <div class="binduz-er-featured-item">
                                    <div class="binduz-er-thumb success-story-image">
                                        <img src="{{ $successStory->video_thumbnail ?? URL::asset('/assets_frontend/images/featured-item-1.jpg') }}"
                                            alt="">
                                        <div class="binduz-er-icon">
                                            <a href="#test-popup-{{ $loop->index }}"
                                                class="binduz-er-newsr-popup-audio"><i class="fal fa-play"></i></a>
                                        </div>
                                    </div>
                                    <div class="binduz-er-content">
                                        <h4 class="binduz-er-title">
                                            <a href="{{ route('success-stories-detail', $successStory->slug) }}">
                                                {{ $successStory->title ?? 'El productor Peter CottonTale captura el 2020 en una canción' }}
                                            </a>
                                        </h4>
                                        <div id="test-popup-{{ $loop->index }}"
                                            class="binduz-er-newsr-white-popup mfp-hide">
                                            <iframe width="1280" height="720"
                                                src="{{ $successStory->video_link ?? '' }}"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen></iframe>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class=" col-lg-4">
                    <div class="binduz-er-featured-title">
                        <h4 class="binduz-er-title">Latest</h4>
                    </div>
                    <div class="binduz-er-featured-slider-2">
                        @foreach ($latestSuccessStories as $successStory)
                            @php
                                $videoId = '';
                                if (strpos($successStory->video_link, 'watch?v=') !== false) {
                                    parse_str(parse_url($successStory->video_link, PHP_URL_QUERY), $queryParams);
                                    $videoId = $queryParams['v'] ?? '';
                                } elseif (strpos($successStory->video_link, 'youtu.be/') !== false) {
                                    $videoId = basename(parse_url($successStory->video_link, PHP_URL_PATH));
                                }
                            @endphp
                            <div class="binduz-er-featured-item">
                                <div class="binduz-er-thumb success-story-image">
                                    <img src="{{ $successStory->video_thumbnail ?? URL::asset('/assets_frontend/images/featured-item-1.jpg') }}"
                                        alt="">
                                    <div class="binduz-er-icon">
                                        <a href="#test-popup-1" class="binduz-er-newsr-popup-audio"><i
                                                class="fal fa-play"></i></a>
                                    </div>
                                </div>
                                <div class="binduz-er-content">
                                    <h4 class="binduz-er-title"><a
                                            href="{{ route('success-stories-detail', $successStory->slug) }}">{{ $successStory->title ?? 'El productor Peter CottonTale captura el 2020 en una canción' }}</a>
                                    </h4>
                                    <div id="test-popup-1" class="binduz-er-newsr-white-popup  mfp-hide">
                                        <iframe width="1280" height="720" src="{{ $successStory->video_link ?? '' }}"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowfullscreen></iframe>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--====== BINDUZ FEATURED PART ENDS ======-->

    <!--====== BINDUZ POPULER NEWS PART START ======-->

    <section class="binduz-er-popular-news-area pt-60 pb-25">
        <div class=" container">
            <div class="row">
                <div class="binduz-er-footer-add">
                    <div class="binduz-er-footer-add-item text-center">
                        <span class="mb-10 d-inline-block">ADVERTISEMENT</span>
                        <img src="{{ URL::asset('/assets_frontend/images/space-bg-4.jpg') }}" alt="">
                    </div>
                </div>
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
                <div class=" col-lg-12">

                    <div class="binduz-er-popular-news-title mt-30">
                        <h4 class="binduz-er-title">Success Stories</h4>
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
                            <div class="binduz-er-popular-news-items">
                                <div class="row g-0" id="success-story-list">
                                    @foreach ($successStories as $successStory)
                                        <div class=" col-lg-4 col-md-6">
                                            <div class="binduz-er-video-post recently-viewed-item">
                                                <div class="binduz-er-latest-news-item">
                                                    <div class="binduz-er-thumb success-story-image">
                                                        <img src="{{ $successStory->image ?? URL::asset('/assets_frontend/images/populer-news-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="binduz-er-content text-break">
                                                        <div class="binduz-er-meta-item">
                                                            <div class="binduz-er-meta-categories">
                                                                <a
                                                                    href="{{ route('success-stories-detail', $successStory->slug) }}">{{ $successStory->category->isNotEmpty() ? $successStory->category->first()->category->name : 'Technology' }}</a>
                                                            </div>
                                                            <div class="binduz-er-meta-date">
                                                                <span><i class="fal fa-calendar-alt"></i>
                                                                    {{ date('jS F Y', strtotime($successStory->created_at)) }}</span>
                                                            </div>
                                                        </div>
                                                        <h5 class="binduz-er-title"><a
                                                                href="{{ route('success-stories-detail', $successStory->slug) }}">{{ $successStory->title ?? 'Honoring Asian Pacific American Heritage' }}</a>
                                                        </h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-2" role="tabpanel" aria-labelledby="pills-2-tab">
                            <div class="binduz-er-popular-news-items">
                                <div class="row g-0">
                                    @foreach ($popularSuccessStories as $successStory)
                                        <div class=" col-lg-4 col-md-6">
                                            <div class="binduz-er-video-post recently-viewed-item">
                                                <div class="binduz-er-latest-news-item">
                                                    <div class="binduz-er-thumb success-story-image">
                                                        <img src="{{ $successStory->image ?? URL::asset('/assets_frontend/images/populer-news-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="binduz-er-content">
                                                        <div class="binduz-er-meta-item">
                                                            <div class="binduz-er-meta-categories">
                                                                <a
                                                                    href="{{ route('success-stories-detail', $successStory->slug) }}">{{ $successStory->category->isNotEmpty() ? $successStory->category->first()->category->name : 'Technology' }}</a>
                                                            </div>
                                                            <div class="binduz-er-meta-date">
                                                                <span><i class="fal fa-calendar-alt"></i>
                                                                    {{ date('jS F Y', strtotime($successStory->created_at)) }}</span>
                                                            </div>
                                                        </div>
                                                        <h5 class="binduz-er-title"><a
                                                                href="{{ route('success-stories-detail', $successStory->slug) }}">{{ $successStory->title ?? 'Honoring Asian Pacific American Heritage' }}</a>
                                                        </h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-3" role="tabpanel" aria-labelledby="pills-3-tab">
                            <div class="binduz-er-popular-news-items">
                                <div class="row g-0">
                                    @foreach ($latestSuccessStories as $successStory)
                                        <div class=" col-lg-4 col-md-6">
                                            <div class="binduz-er-video-post recently-viewed-item">
                                                <div class="binduz-er-latest-news-item">
                                                    <div class="binduz-er-thumb success-story-image">
                                                        <img src="{{ $successStory->image ?? URL::asset('/assets_frontend/images/populer-news-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="binduz-er-content">
                                                        <div class="binduz-er-meta-item">
                                                            <div class="binduz-er-meta-categories">
                                                                <a
                                                                    href="{{ route('success-stories-detail', $successStory->slug) }}">{{ $successStory->category->isNotEmpty() ? $successStory->category->first()->category->name : 'Technology' }}</a>
                                                            </div>
                                                            <div class="binduz-er-meta-date">
                                                                <span><i class="fal fa-calendar-alt"></i>
                                                                    {{ date('jS F Y', strtotime($successStory->created_at)) }}</span>
                                                            </div>
                                                        </div>
                                                        <h5 class="binduz-er-title"><a
                                                                href="{{ route('success-stories-detail', $successStory->slug) }}">{{ $successStory->title ?? 'Honoring Asian Pacific American Heritage' }}</a>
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

            </div>
        </div>
    </section>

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
                                <a href="javascript:void(0);"
                                   class="subcategory-filter btn mx-2 rounded-pill subcategory"
                                   data-subcategory-id="${subcat.id}">
                                    ${subcat.name}
                                </a>
                            `);
                        });

                        // Auto-load the first subcategory's interviews and success stories (if exists)
                        if (response.length > 0) {

                            loadSuccessStories(response[0].id);
                        }
                    }
                });
            }

            // Handle subcategory click (filters interviews and success stories)
            $(document).on("click", ".subcategory-filter", function() {
                $(".subcategory-filter").removeClass("btn-dark text-white active").addClass(
                    "btn-outline-dark");
                $(this).addClass("btn-dark text-white active");

                let subcategoryId = $(this).data("subcategory-id");
                loadSuccessStories(subcategoryId);
            });

            // Load success stories dynamically
            function loadSuccessStories(subcategoryId) {
                $.ajax({
                    url: "/success-stories?subcategory_id=" + subcategoryId,
                    type: "GET",
                    success: function(response) {
                        let successStoryList = $("#success-story-list");
                        successStoryList.empty();

                        response.successStories.forEach(successStory => {
                            successStoryList.append(`
                                <div class="col-lg-4 col-md-6">
                                    <div class="binduz-er-video-post recently-viewed-item">
                                        <div class="binduz-er-latest-news-item">
                                            <div class="binduz-er-thumb success-story-image">
                                                <img src="${successStory.image ? successStory.image : '/assets_frontend/images/populer-news-1.jpg'}" alt="">
                                            </div>
                                            <div class="binduz-er-content">
                                                <div class="binduz-er-meta-item">
                                                    <div class="binduz-er-meta-categories">
                                                        <a href="/success-stories-detail/${successStory.slug}">
                                                            ${successStory.category.name ? successStory.category.name : 'Technology'}
                                                        </a>
                                                    </div>
                                                    <div class="binduz-er-meta-date">
                                                        <span><i class="fal fa-calendar-alt"></i> ${successStory.date}</span>
                                                    </div>
                                                </div>
                                                <h5 class="binduz-er-title">
                                                    <a href="/success-stories-detail/${successStory.slug}">
                                                        ${successStory.title ? successStory.title : 'Honoring Asian Pacific American Heritage'}
                                                    </a>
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
