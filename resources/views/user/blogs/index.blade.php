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
                    <div class="binduz-er-recent-news-box">
                        <div class="binduz-er-recent-news-title mb-4">
                            <h3 class="binduz-er-title">My Blogs</h3>
                            <a href="{{ route('user.blogs.create') }}" class="btn download-btn">
                                <i class="fas fa-plus"></i> Create Blog
                            </a>
                        </div>
                        @foreach ($blogs as $blog)
                            <div class="binduz-er-recent-news-item mb-20">
                                <div class="binduz-er-thumb success-story-image">
                                    <img src="{{ $blog->image ?? URL::asset('/assets_frontend/images/latest-news-thumb-1.jpg') }}"
                                        alt="">
                                </div>
                                <div class="binduz-er-content">
                                    <div class="binduz-er-meta-item">
                                        <div class="binduz-er-meta-categories">
                                            <a
                                                href="{{ route('blog-detail', $blog->id) }}">{{ $blog->category->isNotEmpty() ? $blog->category->first()->category->name : 'Technology' }}</a>
                                        </div>
                                        <div class="binduz-er-meta-date">
                                            <span><i class="fal fa-calendar-alt"></i>
                                                {{ date('jS F Y', strtotime($blog->created_at)) }}</span>
                                        </div>
                                    </div>
                                    <h5 class="binduz-er-title"><a
                                            href="{{ route('blog-detail', $blog->id) }}">{{ $blog->title ?? '3 ways to find and support eco-friendly places on Maps' }}</a>
                                    </h5>
                                    <p>{!! $blog->short_content ??
                                        'We woke reasonably late following the feast and free flowing wine night before. After gathering ourselves and our packs, we headed down to our homestay family’s small dining room for breakfast.' !!}</p>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('user.blogs.edit',$blog->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                        <a  class="btn btn-danger btn-sm" href="{{ route('user.blogs.destroy', $blog->id) }}"
                                            onclick="confirmDelete(event,'{{ route('user.blogs.destroy', '') }}', '{{ $blog->id }}')" aria-label="Delete">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                </div>
                            </div>
                        @endforeach
                        <div class="pagination justify-content-center">
                            {{ $blogs->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--====== BINDUZ AUTHOR USER PART ENDS ======-->
@endsection
