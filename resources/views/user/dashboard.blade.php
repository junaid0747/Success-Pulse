<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
    <!--====== BINDUZ AUTHOR USER PART START ======-->

    <section class="binduz-er-author-item-area pb-20">
        <div class=" container">
            <div class="row">
                <div class=" col-lg-3">
                    @include('layout.partials.sidebar_user')
                </div>
                <div class=" col-lg-9">

                    @foreach ($blogs as $blog)
                    <div class="binduz-er-author-item mb-40">
                        <div class="binduz-er-thumb">
                            <img src="{{$blog->image ??  URL::asset('/assets_frontend/images/author-item-6.jpg') }}" alt="" style="max-height: 400px; object-fit: cover;">
                        </div>

                        <div class="binduz-er-content">
                            <div class="binduz-er-meta-item">
                                <div class="binduz-er-meta-categories">
                                    <a href="{{ route('blog-detail',$blog->id) }}">{{ $blog->category->isNotEmpty() ? $blog->category->first()->category->name : 'Technology' }}</a>
                                </div>
                                <div class="binduz-er-meta-date">
                                    <span><i class="fal fa-calendar-alt"></i>{{ formatDate($blog->created_at ?? now()) }}</span>
                                </div>
                            </div>
                            <h3 class="binduz-er-title"><a href="{{ route('blog-detail',$blog->id) }}">{{ $blog->title ?? 'A new certification for health insurance
                                    advertisers in the U.S.' }}</a></h3>
                            <div class="binduz-er-meta-author">
                                <div class="binduz-er-author">
                                    <img src="{{ URL::asset('/assets_frontend/images/user-2.jpg') }}" alt="">
                                    <span>By <span>{{ $blog->user->name ?? '' }}</span></span>
                                </div>
                                <div class="binduz-er-meta-list">
                                    <ul>
                                        <li><i class="fal fa-eye"></i> {{ $blog->views ?? '0' }}</li>



                                        <li class="like-btn" data-url="{{ route('like.toggle') }}"
                                        data-model="{{ get_class($blog) }}" data-id="{{ $blog->id }}">
                                        <i
                                            class="fal fa-heart {{ auth()->check() && $blog->allLikes->where('user_id', auth()->id())->count() > 0 ? 'liked' : '' }}"></i>
                                            <span class="like-count">{{ $blog->allLikes->count() }}</span>
                                    </li>

                                    <li><i class="fal fa-comments"></i> {{ $blog->comments->count() ?? '0' }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>
        </div>
    </section>
@endsection
