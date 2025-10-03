<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
    <!--====== BINDUZ AUTHOR USER PART START ======-->
    <div class="binduz-er-blog-bg-area"></div>
    <section class="binduz-er-author-item-area binduz-er-author-item-layout-1 pb-20">
        <div class=" container">
            <div class="row">
                <div class=" col-lg-9">
                    <div class="binduz-er-author-item mb-40">
                        <div class="binduz-er-content">
                            <div class="binduz-er-meta-item">
                                <div class="binduz-er-meta-categories">
                                    <a
                                        href="#">{{ $successStoriesDetail->category->isNotEmpty() ? $successStoriesDetail->category->first()->category->name : 'Technology' }}</a>
                                </div>
                                <div class="binduz-er-meta-date">
                                    <span><i
                                            class="fal fa-calendar-alt"></i>{{ date('jS F Y', strtotime($successStoriesDetail->created_at)) }}</span>
                                </div>
                            </div>
                            <h3 class="binduz-er-title">
                                {{ $successStoriesDetail->title ?? 'How to port your web app to microsoft teams is really ready for take fight.' }}
                            </h3>
                            <div class="binduz-er-meta-author">
                                <div class="binduz-er-author">
                                    <img src="{{ URL::asset('/assets_frontend/images/user-2.jpg') }}" alt="">
                                    <span>By <span>{{ $successStoriesDetail->user->name ?? 'Rosalina D.' }}</span></span>
                                </div>
                                <div class="binduz-er-meta-list">
                                    <ul>

                                        <li><i class="fal fa-eye"></i>{{ $successStoriesDetail->views ?? '0' }}</li>


                                        <li class="like-btn" data-url="{{ route('like.toggle') }}"
                                            data-model="{{ get_class($successStoriesDetail) }}"
                                            data-id="{{ $successStoriesDetail->id }}">
                                            <i
                                                class="fal fa-heart {{ auth()->check() && $successStoriesDetail->allLikes->where('user_id', auth()->id())->count() > 0 ? 'liked' : '' }}"></i>

                                            <span class="like-count">{{ $successStoriesDetail->allLikes->count() }}</span>
                                        </li>

                                        <li><i class="fal fa-comments"></i>
                                            {{ $successStoriesDetail->comments->count() ?? '0' }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class=" col-lg-2">

                            </div>
                            <div class=" col-lg-10">
                                <div class="binduz-er-blog-details-box">

                                    <div class="row align-items-center pt-60">
                                        <div class=" col-lg-12">
                                            <div class="binduz-er-video-post binduz-er-recently-viewed-item">
                                                <div class="binduz-er-latest-news-item">
                                                    @php
                                                        // Extract video ID
                                                        $videoId = '';
                                                        if (
                                                            strpos($successStoriesDetail->video_link, 'watch?v=') !==
                                                            false
                                                        ) {
                                                            parse_str(
                                                                parse_url(
                                                                    $successStoriesDetail->video_link,
                                                                    PHP_URL_QUERY,
                                                                ),
                                                                $queryParams,
                                                            );
                                                            $videoId = $queryParams['v'] ?? '';
                                                        } elseif (
                                                            strpos($successStoriesDetail->video_link, 'youtu.be/') !==
                                                            false
                                                        ) {
                                                            $videoId = basename(
                                                                parse_url(
                                                                    $successStoriesDetail->video_link,
                                                                    PHP_URL_PATH,
                                                                ),
                                                            );
                                                        }

                                                    @endphp
                                                    <div class="binduz-er-thumb">
                                                        <img src="{{ $successStoriesDetail->image ?? URL::asset('/assets_frontend/images/editors-pack-thumb-1.jpg') }}"
                                                            alt="">
                                                        <div class="binduz-er-play">
                                                            <a href="https://www.youtube.com/watch?v={{ $videoId }}"
                                                                class="binduz-er-video-popup"
                                                                data-video-id="{{ $videoId }}">
                                                                <i class="fas fa-play"></i>
                                                            </a>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                    <div class="binduz-er-text">
                                        {!! $successStoriesDetail->content ?? '' !!}
                                    </div>

                                    <div class="binduz-er-quote-text">
                                        <p>Lining concealed back zip fasten swing style high waisted double layer full
                                            pattern floral creating your app package.</p>
                                        <span>By <span>Rosalina D.</span></span>

                                    </div>

                                    <div class="binduz-er-text mt-50">
                                        <div class="binduz-er-text">
                                            {!! $successStoriesDetail->content_two ?? '' !!}
                                        </div>
                                        </ul>
                                    </div>



                                    <div class="binduz-er-footer-add-item text-center pt-55">
                                        <span class="binduz-er-mb-10 d-inline-block">ADVERTISEMENT</span>
                                        <img src="{{ URL::asset('/assets_frontend/images/space-bg-4.jpg') }}"
                                            alt="">
                                    </div>
                                    <div
                                        class="binduz-er-social-share-tag d-block d-sm-flex justify-content-between align-items-center">
                                        <div class="binduz-er-tag">
                                            <ul>
                                                <li><a href="#">Popular</a></li>
                                                <li><a href="#">Desgin</a></li>
                                                <li><a href="#">UX</a></li>
                                            </ul>
                                        </div>
                                        <div class="binduz-er-social">
                                            <ul>
                                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                <li><a href="#"><i class="fab fa-typo3"></i></a></li>
                                                <li><a href="#"><i class="fab fa-staylinked"></i></a></li>
                                                <li><a href="#"><i class="fab fa-tumblr"></i></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div
                                        class="binduz-er-blog-post-prev-next d-flex justify-content-between align-items-center">
                                        <div class="binduz-er-post-prev-next">
                                            <a href="#">
                                                <span>Prev Post</span>
                                                <h4 class="binduz-er-title">Tips On Minimalist</h4>
                                            </a>
                                        </div>
                                        <div class="binduz-er-post-prev-next text-end">
                                            <a href="#">
                                                <span>Next Post</span>
                                                <h4 class="binduz-er-title">Less Is More</h4>
                                            </a>
                                        </div>
                                        <div class="binduz-er-post-bars">
                                            <a href="#"><img
                                                    src="{{ URL::asset('/assets_frontend/images/icon/post-bars.png') }}"
                                                    alt=""></a>
                                        </div>
                                    </div>

                                    <div class="binduz-er-blog-post-newsletter">
                                        <div class="binduz-er-populer-news-sidebar-newsletter author-page-newsletter mt-40">
                                            <div class="binduz-er-newsletter-box text-center">
                                                <img src="{{ URL::asset('/assets_frontend/images/icon/icon-4.png') }}"
                                                    alt="">
                                                <p>Newsletter</p>
                                                <h3 class="binduz-er-title">Get every weekly update & insights</h3>
                                                <div class="binduz-er-input-box">
                                                    <form method="POST" action="{{ route('newsletter-subscription') }}">
                                                        @csrf
                                                        <input type="text" name="email" placeholder="Enter your email"
                                                            required>
                                                        <button type="submit">Subscribe</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="binduz-er-blog-post-form">
                                        <form action="{{ route('comment.store') }}" method="POST">
                                            @csrf
                                            <div class="binduz-er-blog-post-title">
                                                <h3 class="binduz-er-title">Leave a Reply</h3>
                                            </div>
                                            <div class="row">
                                                <input type="hidden" name="model_type"
                                                    value="{{ get_class($successStoriesDetail) }}">
                                                <input type="hidden" name="model_id"
                                                    value="{{ $successStoriesDetail->id }}">
                                                <div class=" col-lg-12">
                                                    <div class="binduz-er-input-box">
                                                        <textarea name="content" id="#" cols="30" rows="10" placeholder="Enter message" required></textarea>
                                                    </div>
                                                </div>
                                                <div class=" col-lg-12">
                                                    <div class="binduz-er-input-box">
                                                        <input name="name" type="text"
                                                            placeholder="Enter full name">
                                                    </div>
                                                    <div class="binduz-er-input-box">
                                                        <input type="email" name="email" placeholder="Email address">
                                                    </div>
                                                </div>
                                                <div class=" col-lg-12">
                                                    <div class="binduz-er-input-box text-end mt-15">
                                                        <button type="submit" class="binduz-er-main-btn">Post
                                                            Comment</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="binduz-er-featured-title mt-5">
                                    <h4 class="binduz-er-title">FAQS</h4>
                                </div>
                                <!-- FAQ 1 - Bootstrap Brain Component -->
                                <div class="accordion accordion-flush" id="accordionExample">
                                    @foreach($faqs as $index => $faq)
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="heading{{ $index }}">
                                                <button class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }}" type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#collapse{{ $index }}"
                                                    aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                                    aria-controls="collapse{{ $index }}">
                                                    {{ $faq->question }}
                                                </button>
                                            </h2>
                                            <div id="collapse{{ $index }}"
                                                class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                                aria-labelledby="heading{{ $index }}"
                                                data-bs-parent="#accordionExample">
                                                <div class="accordion-body break-words">
                                                    {!! \Illuminate\Support\Str::limit($faq->answer, 300) !!}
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
        @php
            $relatedConfigs = [
                'relatedCourses' => [
                    'title' => 'Related Courses',
                    'route' => fn($item) => route('course-detail', $item->slug),
                    'category' => fn($item) => optional($item->category->first()?->category)->name ?? 'Course',
                ],
                'relatedSuccessStories' => [
                    'title' => 'Related Success Stories',
                    'route' => fn($item) => route('success-stories-detail', $item->slug),
                    'category' => fn($item) => optional($item->category)->name ?? 'Success Story',
                ],
                'relatedBusinessIdeas' => [
                    'title' => 'Related Business Ideas',
                    'route' => fn($item) => route('business-ideas-detail', $item->slug),
                    'category' => fn($item) => optional($item->category)->name ?? 'Business Idea',
                ],
                'relatedBusinessNews' => [
                    'title' => 'Related Business News',
                    'route' => fn($item) => route('business-news-detail', $item->slug),
                    'category' => fn($item) => optional($item->category)->name ?? 'News',
                ],
                'relatedBlogs' => [
                    'title' => 'Related Blogs',
                    'route' => fn($item) => route('blog-detail', $item->slug),
                    'category' => fn($item) => optional($item->category)->name ?? 'Blog',
                ],
                'relatedInterviews' => [
                    'title' => 'Related Interviews',
                    'route' => fn($item) => route('interview-detail', $item->slug),
                    'category' => fn($item) => optional($item->category)->name ?? 'Interview',
                ],
                'relatedResources' => [
                    'title' => 'Related Resources',
                    'route' => fn($item) => route('resources-detail', $item->slug),
                    'category' => fn($item) => optional($item->category)->name ?? 'Resource',
                ],
            ];
        @endphp

        <div class="container">
            {{-- Tags --}}
            <div class="binduz-er-social-share-tag d-block d-sm-flex justify-content-between align-items-center">
                <div class="binduz-er-tag">
                    <ul>
                        @forelse($successStoriesDetail->tags as $tag)
                            <li><a href="{{ route('tag.page', ['success-stories', $tag->slug]) }}">{{ $tag->name }}</a></li>
                        @empty
                            <li><a href="#">No Tags</a></li>
                        @endforelse
                    </ul>
                </div>
            </div>

            @foreach ($goupedMerge as $key => $items)
                @if ($items->isNotEmpty() && isset($relatedConfigs[$key]))
                    <div class="binduz-er-featured-title mt-5">
                        <h4 class="binduz-er-title">{{ $relatedConfigs[$key]['title'] }}</h4>
                    </div>

                    <div class="row">
                        @foreach ($items as $item)
                            <div class="col-lg-3 col-md-6 interview-item">
                                <div class="binduz-er-video-post-item">
                                    <div class="binduz-er-trending-news-list-box border shadow-lg">
                                        <div class="binduz-er-thumb success-story-image">
                                            <img src="{{ asset($item->image ?? 'default.jpg') }}" class="card-img-top"
                                                alt="{{ $item->alt_image ?? 'image' }}">
                                        </div>
                                        <div class="binduz-er-content p-2">
                                            <div class="binduz-er-meta-item">
                                                <div class="binduz-er-meta-categories">
                                                    <a href="{{ $relatedConfigs[$key]['route']($item) }}">
                                                        {{ $relatedConfigs[$key]['category']($item) }}
                                                    </a>
                                                </div>
                                                <div class="binduz-er-meta-date">
                                                    <span><i class="fal fa-calendar-alt"></i>
                                                        {{ $item->created_at->format('jS F Y') }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="binduz-er-trending-news-list-title">
                                                <h4 class="binduz-er-title">
                                                    <a href="{{ $relatedConfigs[$key]['route']($item) }}">
                                                        {{ $item->heading }}
                                                    </a>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endforeach
        </div>
    </section>
@endsection
