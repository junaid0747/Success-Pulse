<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
    <section class="binduz-er-news-slider-2-area pt-50">
        <div class=" container-fluid p-0">
            <div class="row">
                <div class=" col-lg-12">
                    <div class="binduz-er-news-slider-2-item">
                        @foreach ($latestBusinessIdeas as $latestIdeas)
                            <div class="binduz-er-news-viewed-most">
                                <div class="binduz-er-thumb success-story-image">
                                    <img src="{{ $latestIdeas->image ?? URL::asset('/assets_frontend/images/news-slider-1.jpg') }}"
                                        alt="">
                                </div>
                                <div class="binduz-er-content">
                                    <div class="binduz-er-meta-item">
                                        <div class="binduz-er-meta-categories">
                                            <a
                                                href="{{ route('business-ideas-detail', $latestIdeas->slug) }}">{{ $latestIdeas->category->isNotEmpty() ? $latestIdeas->category->first()->category->name : 'Technology' }}</a>
                                        </div>
                                        <div class="binduz-er-meta-date">
                                            <span><i class="fal fa-calendar-alt"></i>
                                                {{ date('jS F Y', strtotime($latestIdeas->created_at)) }}</span>
                                        </div>
                                    </div>
                                    <h4 class="binduz-er-title"><a
                                            href="{{ route('business-ideas-detail', $latestIdeas->slug) }}">{{ $latestIdeas->title ?? 'Sparks of inspiration to the new trend 2021' }}</a>
                                    </h4>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--====== BINDUZ NEWS SLIDER 2 PART ENDS ======-->


    <!--====== ADD  PART START ======-->

    <div class="binduz-er-footer-add pb-60 pt-25">
        <div class=" container">
            <div class="row">
                <div class=" col-lg-12">
                    <div class="binduz-er-footer-add-item text-center">
                        <span class="binduz-er-mb-10 d-inline-block">ADVERTISEMENT</span>
                        <img src="{{ URL::asset('/assets_frontend/images/space-bg-4.jpg') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>


    <section class="binduz-er-featured-2-area pt-30 pb-60">
        <div class=" container">
            <div class="row">
                <div class=" col-lg-4">
                    <div class="binduz-er-featured-title">
                        <h4 class="binduz-er-title">Popular</h4>
                    </div>
                    <div class="binduz-er-featured-slider-2">
                        @foreach ($popularBusinessIdeas as $businessIdea)
                            @php
                                $videoId = '';
                                if (strpos($businessIdea->video_link, 'watch?v=') !== false) {
                                    parse_str(parse_url($businessIdea->video_link, PHP_URL_QUERY), $queryParams);
                                    $videoId = $queryParams['v'] ?? '';
                                } elseif (strpos($businessIdea->video_link, 'youtu.be/') !== false) {
                                    $videoId = basename(parse_url($businessIdea->video_link, PHP_URL_PATH));
                                }
                            @endphp

                            <div class="binduz-er-featured-item">
                                <div class="binduz-er-thumb success-story-image">
                                    <img src="{{ $businessIdea->video_thumbnail ?? URL::asset('/assets_frontend/images/featured-item-1.jpg') }}"
                                        alt="">
                                    <div class="binduz-er-icon">
                                        <a href="#test-popup-{{ $loop->index }}" class="binduz-er-newsr-popup-audio">
                                            <i class="fal fa-play"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="binduz-er-content">
                                    <h4 class="binduz-er-title"><a
                                            href="{{ route('business-ideas-detail', $businessIdea->slug) }}">{{ $businessIdea->title ?? 'El productor Peter CottonTale captura el 2020 en una canción' }}</a>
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
                @if ($todayBusinessIdeas->isNotEmpty())
                    <div class=" col-lg-4">
                        <div class="binduz-er-featured-title">
                            <h4 class="binduz-er-title">Today</h4>
                        </div>
                        <div class="binduz-er-featured-slider-2">
                            @foreach ($todayBusinessIdeas as $businessIdea)
                                @php
                                    $videoId = '';
                                    if (strpos($businessIdea->video_link, 'watch?v=') !== false) {
                                        parse_str(parse_url($businessIdea->video_link, PHP_URL_QUERY), $queryParams);
                                        $videoId = $queryParams['v'] ?? '';
                                    } elseif (strpos($businessIdea->video_link, 'youtu.be/') !== false) {
                                        $videoId = basename(parse_url($businessIdea->video_link, PHP_URL_PATH));
                                    }
                                @endphp
                                <div class="binduz-er-featured-item">
                                    <div class="binduz-er-thumb success-story-image">
                                        <img src="{{ $businessIdea->video_thumbnail ?? URL::asset('/assets_frontend/images/featured-item-1.jpg') }}"
                                            alt="">
                                        <div class="binduz-er-icon">
                                            <a href="#test-popup-1" class="binduz-er-newsr-popup-audio"><i
                                                    class="fal fa-play"></i></a>
                                        </div>
                                    </div>
                                    <div class="binduz-er-content">
                                        <h4 class="binduz-er-title"><a
                                                href="{{ route('business-ideas-detail', $businessIdea->slug) }}">{{ $businessIdea->title ?? 'El productor Peter CottonTale captura el 2020 en una canción' }}</a>
                                        </h4>
                                        <div id="test-popup-1" class="binduz-er-newsr-white-popup  mfp-hide">
                                            <iframe width="1280" height="720"
                                                src="{{ $businessIdea->video_link ?? '' }}"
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
                        @foreach ($latestBusinessIdeas as $businessIdea)
                            @php
                                $videoId = '';
                                if (strpos($businessIdea->video_link, 'watch?v=') !== false) {
                                    parse_str(parse_url($businessIdea->video_link, PHP_URL_QUERY), $queryParams);
                                    $videoId = $queryParams['v'] ?? '';
                                } elseif (strpos($businessIdea->video_link, 'youtu.be/') !== false) {
                                    $videoId = basename(parse_url($businessIdea->video_link, PHP_URL_PATH));
                                }
                            @endphp
                            <div class="binduz-er-featured-item">
                                <div class="binduz-er-thumb success-story-image">
                                    <img src="{{ $businessIdea->video_thumbnail ?? URL::asset('/assets_frontend/images/featured-item-1.jpg') }}"
                                        alt="">
                                    <div class="binduz-er-icon">
                                        <a href="#test-popup-1" class="binduz-er-newsr-popup-audio"><i
                                                class="fal fa-play"></i></a>
                                    </div>
                                </div>
                                <div class="binduz-er-content">
                                    <h4 class="binduz-er-title"><a
                                            href="{{ route('business-ideas-detail', $businessIdea->slug) }}">{{ $businessIdea->title ?? 'El productor Peter CottonTale captura el 2020 en una canción' }}</a>
                                    </h4>
                                    <div id="test-popup-1" class="binduz-er-newsr-white-popup  mfp-hide">
                                        <iframe width="1280" height="720" src="{{ $businessIdea->video_link ?? '' }}"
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
                        <h4 class="binduz-er-title">Business Ideas</h4>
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
                        </ul>

                    </div>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-1" role="tabpanel"
                            aria-labelledby="pills-1-tab">
                            <div class="binduz-er-popular-news-items">
                                <div class="row g-0" id="business-ideas-list">
                                    @foreach ($businessIdeas as $businessIdea)
                                        <div class=" col-lg-4 col-md-6">
                                            <div class="binduz-er-video-post recently-viewed-item">
                                                <div class="binduz-er-latest-news-item">
                                                    <div class="binduz-er-thumb success-story-image">
                                                        <img src="{{ $businessIdea->image ?? URL::asset('/assets_frontend/images/populer-news-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="binduz-er-content">
                                                        <div class="binduz-er-meta-item">
                                                            <div class="binduz-er-meta-categories">
                                                                <a
                                                                    href="{{ route('business-ideas-detail', $businessIdea->slug) }}">{{ $businessIdea->category->isNotEmpty() ? $businessIdea->category->first()->category->name : 'Technology' }}</a>
                                                            </div>
                                                            <div class="binduz-er-meta-date">
                                                                <span><i class="fal fa-calendar-alt"></i>
                                                                    {{ date('jS F Y', strtotime($businessIdea->created_at)) }}</span>
                                                            </div>
                                                        </div>
                                                        <h5 class="binduz-er-title"><a
                                                                href="{{ route('business-ideas-detail', $businessIdea->slug) }}">{{ $businessIdea->title ?? 'Honoring Asian Pacific American Heritage' }}</a>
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
                                    @foreach ($popularBusinessIdeas as $businessIdea)
                                        <div class=" col-lg-4 col-md-6">
                                            <div class="binduz-er-video-post recently-viewed-item">
                                                <div class="binduz-er-latest-news-item">
                                                    <div class="binduz-er-thumb success-story-image">
                                                        <img src="{{ $businessIdea->image ?? URL::asset('/assets_frontend/images/populer-news-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="binduz-er-content">
                                                        <div class="binduz-er-meta-item">
                                                            <div class="binduz-er-meta-categories">
                                                                <a
                                                                    href="{{ route('business-ideas-detail', $businessIdea->slug) }}">{{ $businessIdea->category->isNotEmpty() ? $businessIdea->category->first()->category->name : 'Technology' }}</a>
                                                            </div>
                                                            <div class="binduz-er-meta-date">
                                                                <span><i class="fal fa-calendar-alt"></i>
                                                                    {{ date('jS F Y', strtotime($businessIdea->created_at)) }}</span>
                                                            </div>
                                                        </div>
                                                        <h5 class="binduz-er-title"><a
                                                                href="{{ route('business-ideas-detail', $businessIdea->slug) }}">{{ $businessIdea->title ?? 'Honoring Asian Pacific American Heritage' }}</a>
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
                                    @foreach ($latestBusinessIdeas as $businessIdea)
                                        <div class=" col-lg-4 col-md-6">
                                            <div class="binduz-er-video-post recently-viewed-item">
                                                <div class="binduz-er-latest-news-item">
                                                    <div class="binduz-er-thumb success-story-image">
                                                        <img src="{{ $businessIdea->image ?? URL::asset('/assets_frontend/images/populer-news-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="binduz-er-content">
                                                        <div class="binduz-er-meta-item">
                                                            <div class="binduz-er-meta-categories">
                                                                <a
                                                                    href="{{ route('business-ideas-detail', $businessIdea->slug) }}">{{ $businessIdea->category->isNotEmpty() ? $businessIdea->category->first()->category->name : 'Technology' }}</a>
                                                            </div>
                                                            <div class="binduz-er-meta-date">
                                                                <span><i class="fal fa-calendar-alt"></i>
                                                                    {{ date('jS F Y', strtotime($businessIdea->created_at)) }}</span>
                                                            </div>
                                                        </div>
                                                        <h5 class="binduz-er-title"><a
                                                                href="{{ route('business-ideas-detail', $businessIdea->slug) }}">{{ $businessIdea->title ?? 'Honoring Asian Pacific American Heritage' }}</a>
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
                    <a href="javascript:void(0);" class="subcategory-filter btn mx-2 rounded-pill subcategory"
                       data-subcategory-id="${subcat.id}">
                        ${subcat.name}
                    </a>
                `);
                        });

                        // Auto-load the first subcategory's businessIdeas (if exists)
                        if (response.length > 0) {
                            loadBusinessIdeas({
                                subcategory_id: response[0].id
                            });
                        }
                    }
                });
            }

            // Handle subcategory click (filters businessIdeas)
            $(document).on("click", ".subcategory-filter", function() {
                $(".subcategory-filter").removeClass("btn-dark text-white active").addClass(
                    "btn-outline-dark");
                $(this).addClass("btn-dark text-white active");

                let subcategoryId = $(this).data("subcategory-id");
                loadBusinessIdeas({
                    subcategory_id: subcategoryId
                });
            });

            // Handle region click (filters businessIdeas by region)
            $(document).on("click", ".region-filter", function() {
                let region = $(this).data("region");
                loadBusinessIdeas({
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

            // Load businessIdeas dynamically based on subcategory or region
            function loadBusinessIdeas(filter) {
                let url = "/business-ideas";

                if (filter.subcategory_id) {
                    url += "?subcategory_id=" + filter.subcategory_id;
                } else if (filter.region) {
                    url += "?region=" + encodeURIComponent(filter.region);
                }

                $.ajax({
                    url: url,
                    type: "GET",
                    success: function(response) {
                        let businessIdeasList = $("#business-ideas-list");
                        businessIdeasList.empty();

                        response.businessIdeas.forEach(businessIdea => {
                            businessIdeasList.append(`
                         <div class=" col-lg-4 col-md-6">
                                    <div class="binduz-er-video-post recently-viewed-item">
                                        <div class="binduz-er-latest-news-item">
                                            <div class="binduz-er-thumb success-story-image">
                                               <img src="${businessIdea.image ? businessIdea.image : '/assets_frontend/images/populer-news-1.jpg'}" alt="">
                                            </div>
                                            <div class="binduz-er-content">
                                                <div class="binduz-er-meta-item">
                                                    <div class="binduz-er-meta-categories">
                                                      <a href="/business-ideas-detail/${businessIdea.slug}">${businessIdea.category.name ? businessIdea.category.name : 'Technology'}</a>
                                                    </div>
                                                    <div class="binduz-er-meta-date">
                                                        <span><i class="fal fa-calendar-alt"></i> ${formatDate(businessIdea.created_at)}</span>
                                                    </div>
                                                </div>
                                                <h5 class="binduz-er-title"><a href="/business-ideas-detail/${businessIdea.slug}">${businessIdea.title ? businessIdea.title : 'Honoring Asian Pacific American Heritage'}</a></h5>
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
