<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
    <!--====== BINDUZ VIDEO POST PART START ======-->
    <div class="binduz-er-blog-bg-area d-flex justify-content-center align-items-center">
        <div class="container">
            <div class="row d-flex justify-content-center align-items-center" style="min-height: 100vh; text-align: center;">
                <div class="col-12">
                    <h1 class="text-white">
                        {{ $interviewsPageSetting->heaind ?? ' Courses' }}
                    </h1>
                    <p class="text-white">{{ $interviewsPageSetting->description ?? '' }}</p>
                </div>
            </div>
        </div>
    </div>

    <section class="binduz-er-popular-news-area pt-60 pb-25">
        <div class="container mb-5">
            <div class="row height d-flex justify-content-center align-items-center">
                <div class="col-md-8">
                    <form action="{{ route('courses-category') }}" method="GET">
                        <div class="search rounded-pill">
                            <i class="fa fa-search"></i>
                            <input type="text" class="form-control rounded-pill" name="search" placeholder="Search">
                            <button class="btn  rounded-pill" type="submit">Search</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
        <div class=" container">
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
                <div class="col-lg-9 col-md-12">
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
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="binduz-er-trending-news-list">
                                <div class="tab-content mt-50" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-1" role="tabpanel"
                                        aria-labelledby="pills-1-tab">
                                        <div class="row" id="courses-list">
                                            @foreach ($courses as $course)
                                                <div class="col-xl-4 col-lg-6 col-md-6">
                                                    <div class="binduz-er-main-posts-item">
                                                        <div class="binduz-er-trending-news-list-box">
                                                            <div class="binduz-er-thumb">
                                                                <img src="{{ $course->image ?? URL::asset('/assets_frontend/images/main-post-thumb-1.jpg') }}"
                                                                    alt="">
                                                            </div>
                                                            <div class="binduz-er-content">
                                                                <div class="binduz-er-meta-item">

                                                                    <a
                                                                        href="#">{{ $course->category->isNotEmpty() ? $course->category->first()->category->name : 'Web Development' }}</a>

                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ date('jS F Y', strtotime($course->created_at)) }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="binduz-er-trending-news-list-title">
                                                                    <h4 class="binduz-er-title"><a
                                                                            href="#">{{ $course->heading ?? 'Full-Stack Web Development Course' }}</a>
                                                                    </h4>

                                                                    <p>{!! Str::limit(strip_tags($course->short_description), 100) !!}</p>

                                                                </div>
                                                                <div class="binduz-er-meta-item my-2">

                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class=""></i>Price :
                                                                            {{ $course->course_price ?? '0' }}</span>
                                                                    </div>
                                                                    <div class="">
                                                                        <a href="{{ route('course-detail', $course->slug) }}"
                                                                            class="btn rounded-lg download-btn">View
                                                                            Course</a>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>

                                                    </div>

                                                </div>
                                            @endforeach

                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-2" role="tabpanel"
                                        aria-labelledby="pills-2-tab">
                                        <div class="row">
                                            @foreach ($popularCourses as $course)
                                                <div class="col-xl-4 col-lg-6 col-md-6">
                                                    <div class="binduz-er-main-posts-item">
                                                        <div class="binduz-er-trending-news-list-box">
                                                            <div class="binduz-er-thumb">
                                                                <img src="{{ $course->image ?? URL::asset('/assets_frontend/images/main-post-thumb-1.jpg') }}"
                                                                    alt="">
                                                            </div>
                                                            <div class="binduz-er-content">
                                                                <div class="binduz-er-meta-item">

                                                                    <a
                                                                        href="#">{{ $course->category->isNotEmpty() ? $course->category->first()->category->name : 'Web Development' }}</a>

                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ date('jS F Y', strtotime($course->created_at)) }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="binduz-er-trending-news-list-title">
                                                                    <h4 class="binduz-er-title"><a
                                                                            href="#">{{ $course->heading ?? 'Full-Stack Web Development Course' }}</a>
                                                                    </h4>

                                                                    <p>{!! Str::limit(strip_tags($course->short_description), 100) !!}</p>

                                                                </div>
                                                                <div class="binduz-er-meta-item my-2">

                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class=""></i>Price :
                                                                            {{ $course->course_price ?? '0' }}</span>
                                                                    </div>
                                                                    <div class="">
                                                                        <a href="{{ route('course-detail', $course->slug) }}"
                                                                            class="btn rounded-lg download-btn">View
                                                                            Course</a>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>

                                                    </div>

                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-3" role="tabpanel"
                                        aria-labelledby="pills-3-tab">
                                        <div class="row">
                                            @foreach ($latestCourses as $course)
                                                <div class="col-xl-4 col-lg-6 col-md-6">
                                                    <div class="binduz-er-main-posts-item">
                                                        <div class="binduz-er-trending-news-list-box">
                                                            <div class="binduz-er-thumb">
                                                                <img src="{{ $course->image ?? URL::asset('/assets_frontend/images/main-post-thumb-1.jpg') }}"
                                                                    alt="">
                                                            </div>
                                                            <div class="binduz-er-content">
                                                                <div class="binduz-er-meta-item">

                                                                    <a
                                                                        href="#">{{ $course->category->isNotEmpty() ? $course->category->first()->category->name : 'Web Development' }}</a>

                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class="fal fa-calendar-alt"></i>
                                                                            {{ date('jS F Y', strtotime($course->created_at)) }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="binduz-er-trending-news-list-title">
                                                                    <h4 class="binduz-er-title"><a
                                                                            href="#">{{ $course->heading ?? 'Full-Stack Web Development Course' }}</a>
                                                                    </h4>

                                                                    <p>{!! Str::limit(strip_tags($course->short_description), 100) !!}</p>

                                                                </div>
                                                                <div class="binduz-er-meta-item my-2">

                                                                    <div class="binduz-er-meta-date">
                                                                        <span><i class=""></i>Price :
                                                                            {{ $course->course_price ?? '0' }}</span>
                                                                    </div>
                                                                    <div class="">
                                                                        <a href="{{ route('course-detail', $course->slug) }}"
                                                                            class="btn rounded-lg download-btn">View
                                                                            Course</a>
                                                                    </div>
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
                        </div>
                    </div>
                </div>
                <div class="  col-lg-3 col-md-12">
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
                                    <li><a href="javascript:void(0);" class="region-filter" data-region="All">All</a>
                                    </li>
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


    <section class="binduz-er-video-post-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="binduz-er-video-post-topbar">
                        <div class="binduz-er-video-post-title">
                            <h3 class="binduz-er-title">Course Categories</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-content" id="pills-tabContent-2">
                <div class="tab-pane fade show active" id="pills-21" role="tabpanel" aria-labelledby="pills-21-tab">
                    <div class="container my-5">
                        <h2 class="text-primary fw-bold"></h2>
                        <p>Choose the course according to your requirements.</p>

                        <div class="row g-4">
                            @foreach ($courseCategories->take(6) as $index => $category)
                                <div class="col-md-4">
                                    <a href="{{ route('courses', $category->slug) }}"
                                        class="text-decoration-none text-dark">
                                        <div class="category-card p-3 shadow-sm rounded">
                                            <div class="d-flex align-items-center mb-4">
                                                @php
                                                    // Dynamically select an icon from category-1 to category-9
                                                    $iconIndex = ($index % 9) + 1;

                                                    // Define an array of background colors for icons
                                                    $bgColors = [
                                                        'bg-primary',
                                                        'bg-success',
                                                        'bg-danger',
                                                        'bg-warning',
                                                        'bg-info',
                                                        'bg-dark',
                                                        'bg-secondary',
                                                        'bg-light',
                                                        'bg-primary',
                                                    ];
                                                    $bgColor = $bgColors[$index % count($bgColors)];
                                                @endphp
                                                <div class="category-icon d-flex justify-content-center align-items-center rounded-circle {{ $bgColor }} me-3"
                                                    style="width: 50px; height: 50px;">
                                                    <img src="{{ URL::asset('/assets_frontend/images/category-icon/category-' . $iconIndex . '.png') }}"
                                                        alt="Category Icon" class="img-fluid">
                                                </div>
                                                <h5 class="mb-0">{{ $category->name ?? '' }}</h5>
                                            </div>
                                            <p class="text-muted mt-2 mb-0">(Total courses:
                                                {{ $category->courses_count ?? '0' }})</p>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>

                        <!-- "See All Categories" Button -->
                        <div class="col-xl-12 col-lg-12 col-md-6 my-4">
                            <div class="d-flex justify-content-center align-items-center">
                                <a class="binduz-er-main-btn" href="{{ route('all-category') }}">Explore All</a>
                            </div>
                        </div>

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
                <div class="col-lg-8 col-md-8">
                    <div class="binduz-er-featured-slider mt-30">
                        <div class="binduz-er-featured-title">
                            <h3 class="binduz-er-title">Students Review</h3>
                        </div>
                        <div class="binduz-er-featured-slider-item">
                            @foreach ($courseReviews as $reviews)
                                <div class="binduz-er-trending-news-list-box">
                                    <div class="binduz-er-thumb">
                                        <img src="assets/images/feature-news-thuimb.jpg" alt="">
                                    </div>
                                    <div class="binduz-er-content">
                                        <div class="binduz-er-review-content">
                                            <h5 class="binduz-er-reviewer-name">{{ $reviews->name ?? 'John Doe' }}</h5>
                                            <div class="binduz-er-review-rating">
                                                ⭐⭐⭐⭐⭐
                                            </div>
                                            <p>"{{ $reviews->comment ?? 'This course was very insightful and well-structured. The instructor explained everything clearly!' }}"
                                            </p>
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
                            loadcourses({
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
                loadcourses({
                    subcategory_id: subcategoryId
                });
            });

            // Handle region click (filters blogs by region)
            $(document).on("click", ".region-filter", function() {
                let region = $(this).data("region");
                loadcourses({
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

            // Load courses dynamically based on subcategory or region
            function loadcourses(filter) {
                let url = "/courses";

                if (filter.subcategory_id) {
                    url += "?subcategory_id=" + filter.subcategory_id;
                } else if (filter.region) {
                    url += "?region=" + encodeURIComponent(filter.region);
                }

                $.ajax({
                    url: url,
                    type: "GET",
                    success: function(response) {
                        let coursesList = $("#courses-list");
                        coursesList.empty();

                        response.courses.forEach(course => {
                            coursesList.append(`

                             <div class="col-xl-4 col-lg-6 col-md-6">
                                                <div class="binduz-er-main-posts-item">
                                                    <div class="binduz-er-trending-news-list-box">
                                                        <div class="binduz-er-thumb">
                                                           <img src="${course.image ? course.image : '/assets_frontend/images/populer-news-1.jpg'}" alt="">
                                                        </div>
                                                        <div class="binduz-er-content">
                                                            <div class="binduz-er-meta-item">

                                                                   <a href="/course-detail/${course.slug}">${course.category.name ? course.category.name : 'Technology'}</a>

                                                                <div class="binduz-er-meta-date">
                                                                    <span><i class="fal fa-calendar-alt"></i> ${formatDate(course.created_at)}</span>
                                                                </div>
                                                            </div>
                                                            <div class="binduz-er-trending-news-list-title">
                                                                <h4 class="binduz-er-title"><a href="">${course.title ? course.title : 'Honoring Asian Pacific American Heritage'}</a></h4>

                                                            </div>
                                                            <div class="binduz-er-meta-item">
                                                                <div class="binduz-er-meta-categories">
                                                                    <a href="/course-detail/${course.slug}">View Course</a>
                                                                </div>
                                                                <div class="binduz-er-meta-date">
                                                                    <span><i class=""></i>Price : ${course.course_price ? course.course_price : '0'}</span>
                                                                </div>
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
