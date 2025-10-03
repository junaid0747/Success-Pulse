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
                            <h3 class="binduz-er-title">My Success Stories</h3>
                            <a href="{{ route('user.success.stories.create') }}" class="btn download-btn">
                                <i class="fas fa-plus"></i> Create Success Stories
                            </a>
                        </div>
                        @foreach ($successStories as $successStory)
                            <div class="binduz-er-recent-news-item mb-20">
                                <div class="binduz-er-thumb image-size-one">
                                    <img src="{{ $successStory->image ?? URL::asset('/assets_frontend/images/latest-news-thumb-1.jpg') }}"
                                        alt="">
                                </div>
                                <div class="binduz-er-content">
                                    <div class="binduz-er-meta-item">
                                        <div class="binduz-er-meta-categories">
                                            <a
                                                href="{{ route('success-stories-detail', $successStory->id) }}">{{ $successStory->category->isNotEmpty() ? $successStory->category->first()->category->name : 'Technology' }}</a>
                                        </div>
                                        <div class="binduz-er-meta-date">
                                            <span><i class="fal fa-calendar-alt"></i>
                                                {{ date('jS F Y', strtotime($successStory->created_at)) }}</span>
                                        </div>
                                    </div>
                                    <h5 class="binduz-er-title"><a
                                            href="{{ route('success-stories-detail', $successStory->id) }}">{{ $successStory->title ?? '3 ways to find and support eco-friendly places on Maps' }}</a>
                                    </h5>
                                    <p>{!! \Illuminate\Support\Str::words($successStory->content ?? 'We woke reasonably late following the feast and free flowing wine night before. After gathering ourselves and our packs, we headed down to our homestay family’s small dining room for breakfast.', 30, '...') !!}</p>

                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('user.success.stories.edit',$successStory->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                        <a  class="btn btn-danger btn-sm" href="{{ route('user.success.stories.destroy', $successStory->id) }}"
                                            onclick="confirmDelete(event,'{{ route('user.success.stories.destroy', '') }}', '{{ $successStory->id }}')" aria-label="Delete">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                </div>
                            </div>
                        @endforeach
                        <div class="pagination justify-content-center">
                            {{ $successStories->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--====== BINDUZ AUTHOR USER PART ENDS ======-->
@endsection
