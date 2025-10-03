<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')


    <section class="binduz-er-popular-news-area pt-60 pb-25">
        <div class=" container">
            <div class="row">
                <div class="binduz-er-footer-add">
                    <div class="binduz-er-footer-add-item text-center">
                        <span class="mb-10 d-inline-block">ADVERTISEMENT</span>
                        <img src="{{ URL::asset('/assets_frontend/images/space-bg-4.jpg') }}" alt="">
                    </div>
                </div>
                <div class="col-lg-12 mt-4">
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
                        <h4 class="binduz-er-title">Resources</h4>
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="pills-1-tab" data-bs-toggle="pill" href="#pills-1"
                                    role="tab" aria-controls="pills-1" aria-selected="true">All</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-2-tab" data-bs-toggle="pill" href="#pills-2" role="tab"
                                    aria-controls="pills-2" aria-selected="false">Popular</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-3-tab" data-bs-toggle="pill" href="#pills-3" role="tab"
                                    aria-controls="pills-3" aria-selected="false">Latest</a>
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
                                            <li><a href="javascript:void(0);" class="region-filter"
                                                    data-region="Asia">Asia</a>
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
                        <div class="tab-pane fade show active" id="pills-1" role="tabpanel" aria-labelledby="pills-1-tab">
                            <div class="binduz-er-popular-news-items">
                                <div class="row g-0" id="resources-list">
                                    @foreach ($resources as $resource)
                                        <div class=" col-lg-4 col-md-6">
                                            <div class="binduz-er-video-post recently-viewed-item">
                                                <div class="binduz-er-latest-news-item">
                                                    <div class="binduz-er-thumb success-story-image">
                                                        <img src="{{ $resource->image ?? URL::asset('/assets_frontend/images/populer-news-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="binduz-er-content">
                                                        <div class="binduz-er-meta-item">
                                                            <div class="binduz-er-meta-categories">
                                                                <a
                                                                    href="{{ route('resources-detail', $resource->slug) }}">{{ $resource->category->isNotEmpty() ? $resource->category->first()->category->name : 'Technology' }}</a>
                                                            </div>
                                                            <div class="binduz-er-meta-date">
                                                                <span><i class="fal fa-calendar-alt"></i>
                                                                    {{ date('jS F Y', strtotime($resource->created_at)) }}</span>
                                                            </div>
                                                        </div>
                                                        <h5 class="binduz-er-title"><a
                                                                href="{{ route('resources-detail', $resource->slug) }}">{{ $resource->title ?? 'Honoring Asian Pacific American Heritage' }}</a>
                                                        </h5>
                                                    </div>
                                                    <div class="binduz-er-document mt-50">
                                                        @if (!empty($resource->document))
                                                            <p><strong>Attached Document:</strong></p>

                                                            @if (auth()->check())
                                                                @if ($resource->payment_type == 'Paid')
                                                                    @if (session('payment_success_' . $resource->id))
                                                                        <!-- Payment done, allow download -->
                                                                        <a href="{{ $resource->document }}" download
                                                                            class="btn download-btn rounded-lg"
                                                                            id="autoDownload">Download Document</a>
                                                                    @else
                                                                        <!-- Show Pay Now button -->
                                                                        <form
                                                                            action="{{ url('resources-document-payment', $resource->id) }}"
                                                                            method="POST">
                                                                            @csrf

                                                                            <input type="hidden" id="success-url-1"
                                                                                class="form-control mb-3"
                                                                                name="success_url"
                                                                                value="{{ $resource->price }}" />
                                                                            <input type="hidden" id="payment-amount-1"
                                                                                name="payment_amount"
                                                                                value="{{ $resource->price }}" />

                                                                            <button type="submit"
                                                                                class="btn download-btn">Download for
                                                                                ${{ $resource->price }}</button>
                                                                        </form>
                                                                    @endif
                                                                @else
                                                                    <!-- Free document, allow download -->
                                                                    <a href="{{ $resource->document }}" download
                                                                        class="btn download-btn">Download Document</a>
                                                                @endif
                                                            @else
                                                                <a href="{{ route('login') }}"
                                                                    class="btn download-btn">Login to Download</a>
                                                            @endif
                                                        @endif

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
                                    @foreach ($popularResources as $resource)
                                        <div class=" col-lg-4 col-md-6">
                                            <div class="binduz-er-video-post recently-viewed-item">
                                                <div class="binduz-er-latest-news-item">
                                                    <div class="binduz-er-thumb success-story-image">
                                                        <img src="{{ $resource->image ?? URL::asset('/assets_frontend/images/populer-news-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="binduz-er-content">
                                                        <div class="binduz-er-meta-item">
                                                            <div class="binduz-er-meta-categories">
                                                                <a
                                                                    href="{{ route('resources-detail', $resource->slug) }}">{{ $resource->category->isNotEmpty() ? $resource->category->first()->category->name : 'Technology' }}</a>
                                                            </div>
                                                            <div class="binduz-er-meta-date">
                                                                <span><i class="fal fa-calendar-alt"></i>
                                                                    {{ date('jS F Y', strtotime($resource->created_at)) }}</span>
                                                            </div>
                                                        </div>
                                                        <h5 class="binduz-er-title"><a
                                                                href="{{ route('resources-detail', $resource->slug) }}">{{ $resource->title ?? 'Honoring Asian Pacific American Heritage' }}</a>
                                                        </h5>
                                                    </div>
                                                    <div class="binduz-er-document mt-50">
                                                        @if (!empty($resource->document))
                                                            <p><strong>Attached Document:</strong></p>

                                                            @if (auth()->check())
                                                                @if ($resource->payment_type == 'Paid')
                                                                    @if (session('payment_success_' . $resource->id))
                                                                        <!-- Payment done, allow download -->
                                                                        <a href="{{ $resource->document }}" download
                                                                            class="btn download-btn rounded-lg"
                                                                            id="autoDownload">Download Document</a>
                                                                    @else
                                                                        <!-- Show Pay Now button -->
                                                                        <form
                                                                            action="{{ url('resources-document-payment', $resource->id) }}"
                                                                            method="POST">
                                                                            @csrf

                                                                            <input type="hidden" id="success-url-1"
                                                                                class="form-control mb-3"
                                                                                name="success_url"
                                                                                value="{{ $resource->price }}" />
                                                                            <input type="hidden" id="payment-amount-1"
                                                                                name="payment_amount"
                                                                                value="{{ $resource->price }}" />

                                                                            <button type="submit"
                                                                                class="btn download-btn">Download for
                                                                                ${{ $resource->price }}</button>
                                                                        </form>
                                                                    @endif
                                                                @else
                                                                    <!-- Free document, allow download -->
                                                                    <a href="{{ $resource->document }}" download
                                                                        class="btn download-btn">Download Document</a>
                                                                @endif
                                                            @else
                                                                <a href="{{ route('login') }}"
                                                                    class="btn download-btn">Login to Download</a>
                                                            @endif
                                                        @endif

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
                                    @foreach ($latestResources as $resource)
                                        <div class=" col-lg-4 col-md-6">
                                            <div class="binduz-er-video-post recently-viewed-item">
                                                <div class="binduz-er-latest-news-item">
                                                    <div class="binduz-er-thumb success-story-image">
                                                        <img src="{{ $resource->image ?? URL::asset('/assets_frontend/images/populer-news-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="binduz-er-content">
                                                        <div class="binduz-er-meta-item">
                                                            <div class="binduz-er-meta-categories">
                                                                <a
                                                                    href="{{ route('resources-detail', $resource->slug) }}">{{ $resource->category->isNotEmpty() ? $resource->category->first()->category->name : 'Technology' }}</a>
                                                            </div>
                                                            <div class="binduz-er-meta-date">
                                                                <span><i class="fal fa-calendar-alt"></i>
                                                                    {{ date('jS F Y', strtotime($resource->created_at)) }}</span>
                                                            </div>
                                                        </div>
                                                        <h5 class="binduz-er-title"><a
                                                                href="{{ route('resources-detail', $resource->slug) }}">{{ $resource->title ?? 'Honoring Asian Pacific American Heritage' }}</a>
                                                        </h5>
                                                        <div class="binduz-er-document mt-50">
                                                            @if (!empty($resource->document))
                                                                <p><strong>Attached Document:</strong></p>

                                                                @if (auth()->check())
                                                                    @if ($resource->payment_type == 'Paid')
                                                                        @if (session('payment_success_' . $resource->id))
                                                                            <!-- Payment done, allow download -->
                                                                            <a href="{{ $resource->document }}" download
                                                                                class="btn download-btn rounded-lg"
                                                                                id="autoDownload">Download Document</a>
                                                                        @else
                                                                            <!-- Show Pay Now button -->
                                                                            <form
                                                                                action="{{ url('resources-document-payment', $resource->id) }}"
                                                                                method="POST">
                                                                                @csrf

                                                                                <input type="hidden" id="success-url-1"
                                                                                    class="form-control mb-3"
                                                                                    name="success_url"
                                                                                    value="{{ $resource->price }}" />
                                                                                <input type="hidden"
                                                                                    id="payment-amount-1"
                                                                                    name="payment_amount"
                                                                                    value="{{ $resource->price }}" />

                                                                                <button type="submit"
                                                                                    class="btn download-btn">Download for
                                                                                    ${{ $resource->price }}</button>
                                                                            </form>
                                                                        @endif
                                                                    @else
                                                                        <!-- Free document, allow download -->
                                                                        <a href="{{ $resource->document }}" download
                                                                            class="btn download-btn">Download Document</a>
                                                                    @endif
                                                                @else
                                                                    <a href="{{ route('login') }}"
                                                                        class="btn download-btn">Login to Download</a>
                                                                @endif
                                                            @endif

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

                        // Auto-load the first subcategory's Resources (if exists)
                        if (response.length > 0) {
                            loadResources({
                                subcategory_id: response[0].id
                            });
                        }
                    }
                });
            }

            // Handle subcategory click (filters Resources)
            $(document).on("click", ".subcategory-filter", function() {
                $(".subcategory-filter").removeClass("btn-dark text-white active").addClass(
                    "btn-outline-dark");
                $(this).addClass("btn-dark text-white active");

                let subcategoryId = $(this).data("subcategory-id");
                loadResources({
                    subcategory_id: subcategoryId
                });
            });

            // Handle region click (filters Resources by region)
            $(document).on("click", ".region-filter", function() {
                let region = $(this).data("region");
                loadResources({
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

            // Load Resources dynamically based on subcategory or region
            function loadResources(filter) {
                let url = "/resources";
                let params = [];

                if (filter.subcategory_id) {
                    params.push("subcategory_id=" + filter.subcategory_id);
                }
                if (filter.region) {
                    params.push("region=" + encodeURIComponent(filter.region));
                }

                if (params.length > 0) {
                    url += "?" + params.join("&");
                }

                $.ajax({
                    url: url,
                    type: "GET",
                    success: function(response) {
                        let ResourcesList = $("#resources-list");
                        ResourcesList.empty();

                        response.resources.forEach(resource => {
                            let documentHTML = '';

                            if (resource.document) {
                                if (resource.payment_type === "Paid") {
                                    documentHTML = `
                            <p><strong>Attached Document:</strong></p>
                            ${resource.payment_success ? `
                                    <a href="${resource.document}" download class="btn download-btn rounded-lg">Download Document</a>
                                ` : `
                                    <form action="/resources-document-payment/${resource.id}" method="POST">
                                        @csrf
                                        <input type="hidden" name="success_url" value="${resource.price}" />
                                        <input type="hidden" name="payment_amount" value="${resource.price}" />
                                        <button type="submit" class="btn download-btn">Download for ${resource.price}</button>
                                    </form>
                                `}
                        `;
                                } else {
                                    documentHTML = `
                            <a href="${resource.document}" download class="btn download-btn">Download Document</a>
                        `;
                                }
                            }

                            ResourcesList.append(`
                    <div class="col-lg-4 col-md-6">
                        <div class="binduz-er-video-post recently-viewed-item">
                            <div class="binduz-er-latest-news-item">
                                <div class="binduz-er-thumb success-story-image">
                                    <img src="${resource.image ? resource.image : '/assets_frontend/images/populer-news-1.jpg'}" alt="">
                                </div>
                                <div class="binduz-er-content">
                                    <div class="binduz-er-meta-item">
                                        <div class="binduz-er-meta-categories">
                                            <a href="/resources/resources-detail/${resource.slug}">${resource.category?.name || 'Technology'}</a>
                                        </div>
                                        <div class="binduz-er-meta-date">
                                            <span><i class="fal fa-calendar-alt"></i> ${formatDate(resource.created_at)}</span>
                                        </div>
                                    </div>
                                    <h5 class="binduz-er-title">
                                        <a href="/resources/resources-detail/${resource.id}">${resource.title || 'Honoring Asian Pacific American Heritage'}</a>
                                    </h5>
                                </div>
                                <div class="binduz-er-document mt-50">
                                    ${documentHTML}
                                </div>
                            </div>
                        </div>
                    </div>
                `);
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error("Error loading resources:", error);
                    }
                });
            }

        });
    </script>
@endsection
