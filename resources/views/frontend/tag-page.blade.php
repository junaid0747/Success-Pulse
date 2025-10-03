<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
    <div class="binduz-er-blog-bg-area d-flex justify-content-center align-items-center">
        <div class="container">
            <div class="row d-flex justify-content-center align-items-center" style="min-height: 100vh; text-align: center;">
                <div class="col-12">
                    <h1 class="text-white">
                        {{ $type ?? ' Interviews' }}
                    </h1>

                </div>
            </div>
        </div>
    </div>

    <section class="binduz-er-video-post-area">
        <div class="container">


            <div class="tab-content" id="pills-tabContent-2">
                <div class="tab-pane fade show active" id="pills-21" role="tabpanel" aria-labelledby="pills-21-tab">
                    <div class="row" id="interview-list">
                        @foreach ($tagContent as $index => $interview)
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
                                data-subcategory-id="{{ $interview->category->isNotEmpty() ? $interview->category->first()->category->name : 0 }}">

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
                                                    @if ($type == 'interview')
                                                        <a href="{{ route('interview-detail', $interview->slug) }}">
                                                            {{ $interview->category->isNotEmpty() ? $interview->category->first()->category->name : 'Interview' }}
                                                        </a>
                                                    @elseif($type == 'success-stories')
                                                        <a href="{{ route('success-stories-detail', $interview->slug) }}">
                                                            {{ $interview->category->isNotEmpty() ? $interview->category->first()->category->name : 'Interview' }}
                                                        </a>
                                                    @elseif($type == 'business-ideas')
                                                        <a href="{{ route('business-ideas-detail', $interview->slug) }}">
                                                            {{ $interview->category->isNotEmpty() ? $interview->category->first()->category->name : 'Interview' }}
                                                        </a>
                                                    @elseif($type == 'business-news')
                                                        <a href="{{ route('business-news-detail', $interview->slug) }}">
                                                            {{ $interview->category->isNotEmpty() ? $interview->category->first()->category->name : 'Interview' }}
                                                        </a>
                                                    @elseif($type == 'resource')
                                                        <a href="{{ route('interview-detail', $interview->slug) }}">
                                                            {{ $interview->category->isNotEmpty() ? $interview->category->first()->category->name : 'Interview' }}
                                                        </a>
                                                    @elseif($type == 'blog')
                                                        <a href="{{ route('blog-detail', $interview->slug) }}">
                                                            {{ $interview->category->isNotEmpty() ? $interview->category->first()->category->name : 'Interview' }}
                                                        </a>
                                                    @elseif($type == 'course')
                                                        <a href="{{ route('course-detail', $interview->slug) }}">
                                                            {{ $interview->category->isNotEmpty() ? $interview->category->first()->category->name : 'Interview' }}
                                                        </a>
                                                    @else
                                                        <a href="#">
                                                            {{ $interview->category->isNotEmpty() ? $interview->category->first()->category->name : 'Interview' }}
                                                        </a>
                                                    @endif
                                                </div>
                                                <div class="binduz-er-meta-date">
                                                    <span><i class="fal fa-calendar-alt"></i>
                                                        {{ date('jS F Y', strtotime($interview->created_at)) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="binduz-er-trending-news-list-title">
                                                <h4 class="binduz-er-title">
                                                    @if ($type == 'interview')
                                                    <a href="{{ route('interview-detail', $interview->slug) }}">
                                                          {{ $interview->title ?? '' }}
                                                    </a>
                                                @elseif($type == 'success-stories')
                                                    <a href="{{ route('success-stories-detail', $interview->slug) }}">
                                                          {{ $interview->title ?? '' }}
                                                    </a>
                                                @elseif($type == 'business-ideas')
                                                    <a href="{{ route('business-ideas-detail', $interview->slug) }}">
                                                          {{ $interview->title ?? '' }}
                                                    </a>
                                                @elseif($type == 'business-news')
                                                    <a href="{{ route('business-news-detail', $interview->slug) }}">
                                                          {{ $interview->title ?? '' }}
                                                    </a>
                                                @elseif($type == 'resource')
                                                    <a href="{{ route('interview-detail', $interview->slug) }}">
                                                          {{ $interview->title ?? '' }}
                                                    </a>
                                                @elseif($type == 'blog')
                                                    <a href="{{ route('blog-detail', $interview->slug) }}">
                                                          {{ $interview->title ?? '' }}
                                                    </a>
                                                @elseif($type == 'course')
                                                    <a href="{{ route('course-detail', $interview->slug) }}">
                                                          {{ $interview->title ?? '' }}
                                                    </a>
                                                @else
                                                    <a href="#">
                                                         No data
                                                    </a>
                                                @endif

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
@endsection
