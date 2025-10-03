<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        .course-features {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .course-feature {
            flex: 1;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            text-align: center;
            min-width: 180px;
            background: #f8f9fa;
        }

        .price-box {
            border: 2px solid #f0f0f0;
            padding: 20px;
            border-radius: 10px;
            background: #fff;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .discount-price {
            text-decoration: line-through;
            color: gray;
        }

        .enroll-btn {
            background: #ff5722;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .enroll-btn:hover {
            background: #e64a19;
            color: white;
        }

        .section-title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
            color: #d9534f;
        }

        .certificate-box {
            text-align: center;
            padding: 30px;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .certificate-box img {
            max-width: 100%;
            border-radius: 10px;
        }

        .cert-feature {
            padding: 10px;
            text-align: center;
        }

        .trustpilot {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
        }

        .course-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            text-align: center;
            background: #fff;
        }

        .course-card img {
            width: 100%;
            height: auto;
        }

        .course-card .price {
            font-size: 20px;
            font-weight: bold;
            color: #d9534f;
        }

        .partners {
            background: #fff;
            padding: 30px;
            text-align: center;
        }

        .partners img {
            max-width: 120px;
            margin: 10px;
        }

        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@500&display=swap');

        .course-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 500;
            font-size: 50px;
            line-height: 63px;
            letter-spacing: 0%;
            color: black;
            /* Adjust based on background */
            margin-top: 40px;
            /* Adjust as needed */
            margin-bottom: 40px;
        }
    </style>
    <!--====== BINDUZ TRENDING PART START ======-->

    <section class="binduz-er-trending-area  gray-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="course-title">{{ $course->heading ?? 'Certificate in Environmental Management QLS Level 3' }}
                    </h2>

                    <p class="mb-40">
                        {{ $course->short_description ?? 'Are you interested in this course? Then this is the perfect course for you. Learn how to manage the environment professionally!' }}
                    </p>

                    <!-- Course Features -->
                    <div class="course-features">
                        <div class="course-feature">
                            <i class="fas fa-clock"></i> {{ $course->duration ?? 200 }} Hours Duration
                        </div>
                        <div class="course-feature">
                            <i class="fas fa-certificate"></i> {{ $course->certificate ?? 'Completion Certificate' }}
                        </div>
                        <div class="course-feature">
                            <i class="fas fa-check"></i> {{ $course->requirements ?? 'No Entry Requirements' }}
                        </div>
                        <div class="course-feature">
                            <i class="fas fa-thumbs-up"></i> {{ $course->study ?? 'Endorsed Courses' }}
                        </div>
                    </div>
                </div>

                <!-- Price Box -->
                <div class="col-lg-4">
                    <div class="price-box">
                        <h4>Get Your Course Now</h4>
                        <p>ONLY 1 DAY LEFT AT THIS PRICE</p>
                        @if ($course->tag == 'Free')
                            <h2>Free</h2>
                        @else
                            <p class="discount-price">£{{ $course->course_price ?? '395.00' }}</p>
                            @if ($course->course_discount_price != null)
                                <h2>£{{ $course->course_discount_price ?? '395.00' }}</h2>
                            @else
                                <h2>£{{ $course->course_price ?? '395.00' }}</h2>
                            @endif
                        @endif
                        <a href="{{ $course->redirect_url ?: '#' }}" target="{{ $course->redirect_url ? '_blank' : '_self' }}"
                            rel="noopener noreferrer" class="enroll-btn">
                            ENROL NOW →
                        </a>
                        <p class="mt-2"><small>30-day money-back guarantee</small></p>
                    </div>
                </div>
            </div>

            <!-- Tabs Section -->
            <ul class="nav nav-tabs mt-5">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#overview">Overview</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#content">Course Content</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#career">Career Path</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#endorsement">Course Endorsement</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#faq">FAQs</a>
                </li>
            </ul>

            <div class="tab-content p-3 border border-top-0">
                <div class="tab-pane fade show active" id="overview">
                    <h4>Course Overview</h4>
                    <p>Environmental management is the process used by industries, businesses and individuals to regulate
                        and protect the environment. These processes help organizations reduce their environmental impacts
                        and increase their efficiency.</p>
                </div>
                <div class="tab-pane fade" id="content">
                    <h4>Course Content</h4>
                    <p>Here you will learn about sustainability, pollution control, and regulatory policies.</p>
                </div>
                <div class="tab-pane fade" id="career">
                    <h4>Career Path</h4>
                    <p>Graduates can work in environmental agencies, NGOs, and corporate sustainability teams.</p>
                </div>
                <div class="tab-pane fade" id="endorsement">
                    <h4>Course Endorsement</h4>
                    <p>Accredited by top organizations for quality assurance.</p>
                </div>
                <div class="tab-pane fade" id="faq">
                    <h4>FAQs</h4>
                    <p>Common questions and answers about the course.</p>
                </div>
            </div>
        </div>

        <div class="container mt-5">
            <!-- Certificates Section -->
            <h2 class="section-title">Our Certificates</h2>
            <p class="text-center">Get instant access to a downloadable PDF version of your certificate once you finish your
                course.</p>

            <div class="row align-items-center">
                <div class="col-md-3">
                    <div class="cert-feature">
                        <h5 class="section-title"> Recognised CPD Certification</h5>
                        <p>Fully recognized CPD certification.</p>
                    </div>
                    <div class="cert-feature">
                        <h5 class="section-title"> Download and Print</h5>
                        <p>Print a PDF copy immediately after you finish.</p>
                    </div>
                    <div class="cert-feature">
                        <h5 class="section-title"> Next day dispatch</h5>
                        <p>We send out your certificates the day after you pass.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="certificate-box">
                        <img src="{{ $course->courseCertifications[0]->image ?? URL::asset('/assets_frontend/images/course-certificate.jpg') }}"
                            alt="Certificate">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="cert-feature">
                        <h5 class="section-title"> Unique ID included</h5>
                        <p>Unique ID number that can be verified by employers.</p>
                    </div>
                    <div class="cert-feature">
                        <h5 class="section-title"> Printed on 125gsm in full colour</h5>
                        <p>Professionally printed with great quality.</p>
                    </div>
                    <div class="cert-feature">
                        <h5 class="section-title">Completion dates included</h5>
                        <p>Never forget when to renew your certification.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trustpilot Section -->
        <section class="binduz-er-featured-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-md-8">
                        <div class="binduz-er-featured-slider mt-30">
                            <div class="binduz-er-featured-title">
                                <h3 class="binduz-er-title">Students Review</h3>
                            </div>
                            <div class="binduz-er-featured-slider-item">
                                @foreach ($course->courseLearnerStories as $reviews)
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


                    <div class="col-lg-4">
                        <div class="binduz-er-sidebar-social">
                            <div class="binduz-er-sidebar-title">
                                <h4 class="binduz-er-title">Social Feed</h4>
                            </div>
                            <div class="binduz-er-social-list">
                                <div class="binduz-er-list">
                                    <a href="#">
                                        <span><i class="fab fa-facebook-f"></i> <span>15000</span> Likes</span>
                                        <span>Like</span>
                                    </a>
                                    <a href="#">
                                        <span><i class="fab fa-twitter"></i> <span>15000</span> Likes</span>
                                        <span>Tweet</span>
                                    </a>
                                    <a href="#">
                                        <span><i class="fab fa-behance"></i> <span>5k+</span> Follower</span>
                                        <span>Follow</span>
                                    </a>
                                    <a href="#">
                                        <span><i class="fab fa-youtube"></i> <span>15000</span> Subscribe</span>
                                        <span>Subscribe</span>
                                    </a>
                                </div>
                            </div>
                            <div class="binduz-er-sidebar-add mt-20">
                                <h3 class="binduz-er-title">Build your website & <span>grow your business</span></h3>
                                <a class="binduz-er-main-btn" href="#">Purchase</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Related Courses Section -->
        <section class="binduz-er-trending-today-area">
            <div class="binduz-er-bg-cover"></div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="binduz-er-trending-today-topbar">
                            <div class="binduz-er-trending-today-title">
                                <h3 class="binduz-er-title">Related Courses</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @foreach ($relatedCourse as $item)
                        <div class="col-lg-3 col-md-6">
                            <div class="binduz-er-trending-today-item">
                                <div class="binduz-er-trending-news-list-box">
                                    <div class="binduz-er-thumb">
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
                                                    {{ $item->heading }}
                                                </a>
                                            </h4>
                                        </div>
                                        <div class="binduz-er-meta-categories color-white">
                                            <a href="{{ route('course-detail', $item->id) }}" class="text-warning">View
                                                Course</a>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>
    </section>
@endsection
