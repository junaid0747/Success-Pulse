<!DOCTYPE html>
<html :class="{ 'theme-dark': dark }" x-data="data()" lang="en">

<head>
    @php
        $meta = \App\Http\Controllers\Admin\MetaTagsController::getMetaTags(Route::currentRouteName());
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $meta->title ?? 'SUCCESS PULSE' }}</title>
    <meta name="description" content="{{ $meta->description ?? 'Default Description' }}">
    <meta name="keywords" content="{{ $meta->keywords ?? 'default, seo, laravel' }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ URL::asset('/assets_frontend/images/logo.jpeg') }}">
    @include('layout.partials.head_frontend')
    <style>
        .hero-portal-images {
            width: 50%;
            height: 50%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 8px;
        }

        .blogs-image {
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 8px;
        }

        .success-story-image {
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
        }

        .image-size-one {
            width: 30%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
        }


        /* Category Card */
        .category-card {
            transition: transform 0.3s ease-in-out;
            background: #fff;
        }

        .category-card:hover {
            transform: scale(1.05);
        }

        /* Icon Size */
        .category-icon {
            width: 40px;
            height: 40px;
        }

        /* Adjust Icon Inside */
        .category-icon img {
            width: 24px;
            height: 24px;
        }

        /* FAQs */
        .faq-item {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }

        .faq-question {
            width: 100%;
            text-align: left;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            padding: 10px;
            background: none;
            border: none;
            outline: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-question:focus {
            outline: none;
        }
    </style>



</head>

<body class="">

    @include('layout.partials.nav_frontend')
    @yield('content')
    @include('layout.partials.footer_frontend')
    @include('layout.partials.footer_frontend-script')
</body>

</html>
