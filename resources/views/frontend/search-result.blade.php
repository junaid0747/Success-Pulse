<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
<div class="container mt-5">
    <h2>Search Results for "{{ $query }}"</h2>

    @if ($blogs->isEmpty() && $businessIdeas->isEmpty() && $interviews->isEmpty() && $successStories->isEmpty())
        <p>No results found.</p>
    @endif

    @if(!$blogs->isEmpty())
        <h3>Blogs</h3>
        @foreach ($blogs as $blog)
            <div class="binduz-er-recent-news-item mb-20">
                <div class="binduz-er-thumb success-story-image">
                    <img src="{{ $blog->image ?? asset('/assets_frontend/images/latest-news-thumb-1.jpg') }}" alt="">
                </div>
                <div class="binduz-er-content">
                    <div class="binduz-er-meta-item">
                        <div class="binduz-er-meta-categories">
                            <a href="{{ route('blog-detail', $blog->id) }}">{{ $blog->category->name ?? 'Technology' }}</a>
                        </div>
                        <div class="binduz-er-meta-date">
                            <span><i class="fal fa-calendar-alt"></i> {{ date('jS F Y', strtotime($blog->created_at)) }}</span>
                        </div>
                    </div>
                    <h5 class="binduz-er-title"><a href="{{ route('blog-detail', $blog->id) }}">{{ $blog->title }}</a></h5>
                    <p>{!! $blog->short_content !!}</p>
                </div>
            </div>
        @endforeach
    @endif

    @if(!$businessIdeas->isEmpty())
        <h3>Business Ideas</h3>
        @foreach ($businessIdeas as $businessIdea)
            <div class="col-lg-6 col-md-6">
                <div class="binduz-er-video-post recently-viewed-item">
                    <div class="binduz-er-latest-news-item">
                        <div class="binduz-er-thumb success-story-image">
                            <img src="{{ $businessIdea->image ?? asset('/assets_frontend/images/populer-news-1.jpg') }}" alt="">
                        </div>
                        <div class="binduz-er-content">
                            <div class="binduz-er-meta-item">
                                <div class="binduz-er-meta-categories">
                                    <a href="{{ route('business-ideas-detail', $businessIdea->id) }}">{{ $businessIdea->category->name ?? 'Technology' }}</a>
                                </div>
                                <div class="binduz-er-meta-date">
                                    <span><i class="fal fa-calendar-alt"></i> {{ date('jS F Y', strtotime($businessIdea->created_at)) }}</span>
                                </div>
                            </div>
                            <h5 class="binduz-er-title"><a href="{{ route('business-ideas-detail', $businessIdea->id) }}">{{ $businessIdea->title }}</a></h5>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    @if(!$interviews->isEmpty())
        <h3>Interviews</h3>
        @foreach ($interviews as $interview)
            <div>
                <h5><a href="{{ route('interview-detail', $interview->id) }}">{{ $interview->title }}</a></h5>
            </div>
        @endforeach
    @endif

    @if(!$successStories->isEmpty())
        <h3>Success Stories</h3>
        @foreach ($successStories as $successStory)
            <div>
                <h5><a href="{{ route('success-stories-detail', $successStory->id) }}">{{ $successStory->title }}</a></h5>
            </div>
        @endforeach
    @endif

</div>
@endsection
