<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
<div class="binduz-er-blog-bg-area d-flex justify-content-center align-items-center">
    <div class="container">
        <div class="row d-flex justify-content-center align-items-center" style="min-height: 100vh; text-align: center;">
            <div class="col-12">
                <h1 class="text-white">
                   {{$interviewsPageSetting->heaind ?? ' All Categories'}}
                </h1>
                <p class="text-white">{{ $interviewsPageSetting->description ?? '' }}</p>
            </div>
        </div>
    </div>
</div>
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
                            @foreach ($courseCategories as $index => $category)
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
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
