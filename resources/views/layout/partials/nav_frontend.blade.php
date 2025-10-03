<!--====== OFFCANVAS MENU PART START ======-->

<div class="binduz-er-news-off_canvars_overlay"></div>
<div class="binduz-er-news-offcanvas_menu">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="binduz-er-news-offcanvas_menu_wrapper">
                    <div class="binduz-er-news-canvas_close">
                        <a href="javascript:void(0)"><i class="fal fa-times"></i></a>
                    </div>
                    <div class="binduz-er-news-header-social">
                        <ul class="text-center">
                            <li><a href="#">facebook</a></li>
                            <li><a href="#">Twitter</a></li>
                            <li><a href="#">Skype</a></li>
                        </ul>
                    </div>
                    <div id="menu" class="text-left ">
                        <ul class="binduz-er-news-offcanvas_main_menu">
                            <li class="binduz-er-news-menu-item-has-children binduz-er-news-active">
                                <a href="{{ route('index') }}">Home</a>
                            </li>
                            <li class="binduz-er-news-menu-item-has-children">
                                <a href="{{ route('interviews') }}">Interviews </a>
                            </li>
                            <li class="binduz-er-news-menu-item-has-children">
                                <a href="{{ route('success-stories') }}">Success Stories</a>
                            </li>
                            <li class="binduz-er-news-menu-item-has-children">
                                <a href="{{ route('business-ideas') }}">Business Ideas</a>
                            </li>
                            <li class="binduz-er-news-menu-item-has-children">
                                <a href="{{ route('blogs') }}">Blogs</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Blogs<i class="fa fa-angle-down"></i></a>
                                <ul class="sub-menu">
                                    <li><a href="{{ route('blogs') }}">All Blogs</a></li>
                                    <li><a href="#">Latest Blogs</a></li>
                                    <li><a href="#">Popular Blogs</a></li>
                                    <li><a href="#">Blogs Category</a></li>
                                </ul>
                            </li>
                            <li class="binduz-er-news-menu-item-has-children">
                                <a href="{{ route('about-us') }}"> About</a>
                            </li>
                            <li class="binduz-er-news-menu-item-has-children">
                                <a href="{{ route('contact-us') }}"> Contact</a>
                            </li>
                        </ul>
                    </div>
                    <div class="binduz-er-news-offcanvas_footer">
                        <div class="binduz-er-news-logo text-center mb-30 mt-30">
                            <a href="{{ route('index') }}">
                                <img src="{{ URL::asset('/assets_frontend/images/logo.jpeg') }}" alt="">
                            </a>
                        </div>
                        <p>I’m Michal Škvarenina, a multi-disciplinary designer currently working at Wild and as a
                            freelance designer.</p>
                        <ul>
                            <li><i class="fas fa-phone"></i> +212 34 45 45 98</li>
                            <li><i class="fas fa-home"></i> Angle Bd Abdelmoumen & rue soumaya, Résidence</li>
                            <li><i class="fas fa-envelope"></i> hello@example.com</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--====== OFFCANVAS MENU PART ENDS ======-->



<!--====== SEARCH PART START ======-->

<div class="binduz-er-news-search-box">
    <div class="binduz-er-news-search-header">
        <div class="container mt-60">
            <div class="row">
                <div class="col-6">
                    <img class="image-size-one" src="{{ URL::asset('/assets_frontend/images/logo.jpeg') }}"
                        alt=""> <!-- search title -->
                </div>
                <div class="col-6">
                    <div class="binduz-er-news-search-close float-end">
                        <button class="binduz-er-news-search-close-btn">Close <span></span><span></span></button>
                    </div> <!-- search close -->
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </div> <!-- search header -->
    <div class="binduz-er-news-search-body">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="binduz-er-news-search-form">
                        <form action="{{ route('global.search') }}" method="GET">
                            <input type="text" name="q" placeholder="Search">
                            <button type="submit"><i class="fa fa-search"></i></button>
                        </form>

                    </div>
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </div> <!-- search body -->
</div>

<!--====== SEARCH PART ENDS ======-->

<!--====== BINDUZ TOP HEADER PART START ======-->

{{-- <div class="binduz-er-top-header-area">
    <div class="binduz-er-bg-cover"></div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="binduz-er-topbar-headline">
                    <p><span><i class="fas fa-bolt"></i> Trending News:</span> <a href="#">Miranda halim was
                            viral after finish his workout.</a></p>
                    <p><span><i class="fas fa-bolt"></i> Trending News:</span> <a href="#">Celebrating Asian
                            Pacific American art and cultures</a></p>
                    <p><span><i class="fas fa-bolt"></i> Trending News:</span> <a href="#">Honoring Asian
                            Pacific American Heritage Month at Google</a></p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="binduz-er-topbar-social d-flex justify-content-end align-items-center">

                    <div class="binduz-er-news-subscribe-btn">
                        <a class="binduz-er-main-btn" href="{{ route('become.contributor') }}">Become a Contributor</a>
                    </div>
                    <div class="binduz-er-news-subscribe-btn">
                        <a class="binduz-er-main-btn" href="#subscribeForm">Subscribe</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}

<!--====== BINDUZ TOP HEADER PART ENDS ======-->

<!--====== BINDUZ HEADER PART START ======-->


<?php
$currentRoute = Route::currentRouteName();
?>

@if ($currentRoute === 'course-detail')
    <!-- Tailwind Navbar -->
    <header class="bg-white shadow-lg">
        <div class="container-fluid mx-auto px-4 py-4 flex  lg:items-center justify-end">
            <!-- Logo -->

            <a href="{{ route('index') }}" class="hidden lg:flex text-xl font-bold w-[15%]">
                <img src="{{ $navLogo ?? URL::asset('/assets_frontend/images/logo.jpeg') }}" alt="Logo"
                    class="h-10" style="height: 80px">
            </a>

            <!-- Navigation -->
            <nav class="hidden lg:flex space-x-6 justify-between items-center w-[85%]">
                <a href="{{ route('index') }}" class="text-gray-500 hover:text-black font-medium">Home</a>
                <a href="#" class="text-gray-500 hover:text-black font-medium">Interviews</a>
                <a href="#" class="text-gray-500 hover:text-black font-medium">Success Stories</a>

                <!-- Dropdown Example -->
                <div class="relative group">
                    <!-- Button -->
                    <button class="text-gray-500 hover:text-black font-medium flex items-center">
                        Business Pages <i class="fa fa-angle-down ml-1"></i>
                    </button>

                    <div
                        class="absolute left-0 bg-white shadow-md rounded-md w-40 mt-2 opacity-0  group-hover:opacity-100 group-hover:pointer-events-auto transition-all duration-200">
                        <a href="{{ route('business-ideas') }}"
                            class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Business ideas</a>
                        <a href="{{ route('business-news') }}"
                            class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Business News</a>
                    </div>
                </div>

                <a href="{{ route('courses-category') }}" class="text-black font-semibold">Course</a>
                <a href="{{ route('resources') }}" class="text-gray-500 hover:text-black font-medium">Resources</a>
                <a href="{{ route('become.contributor') }}" class="text-gray-500 hover:text-black font-medium">Become a
                    Contributor</a>


                @if (auth()->check())
                    <a href="{{ route('user.dashboard') }}"
                        class="text-gray-500 hover:text-black font-medium">Dashboard</a>
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        class="text-gray-500 hover:text-black">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-500 hover:text-black">
                        <i class="far fa-user"></i>
                    </a>
                @endif
                @if (Session::has('original_admin_id'))
                    <a href="{{ route('admin.users.endImpersonation') }}"
                        class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-blue-600 rounded-lg focus:outline-none focus:shadow-outline-gray">
                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-6V9h-2v3H8l4 4 4-4h-3z"></path>
                        </svg>
                        <span>End Impersonation</span>
                    </a>
                @endif
                <a class="binduz-er-news-search-open" href="#"><i class="far fa-search"></i></a>
            </nav>

            <!-- Mobile Menu Button -->

            <div class="lg:hidden flex items-end">
                <button class="text-gray-700 focus:outline-none binduz-er-toggle-btn binduz-er-news-canvas_open">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
                {{-- <span class="binduz-er-toggle-btn binduz-er-news-canvas_open d-block d-lg-none">
                        <i class="fal fa-bars"></i>
                    </span> --}}
            </div>
        </div>
    </header>
@else
    <!-- Bootstrap Navbar -->
    <header class="binduz-er-header-area">
        <div class="binduz-er-header-nav">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="navigation">
                            <nav class="navbar navbar-expand-lg">
                                <div class="navbar-brand logo">
                                    <a href="{{ route('index') }}">
                                        <img src="{{ $navLogo ?? URL::asset('/assets_frontend/images/logo.jpeg') }}"
                                            alt="" style="height: 80px">
                                    </a>
                                </div>
                                <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                                    <ul class="navbar-nav m-auto">
                                        <li class="nav-item {{ Request::is('/') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('index') }}">Home</a>
                                        </li>
                                        <li class="nav-item {{ Request::is('interviews') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('interviews') }}">Interviews</a>
                                        </li>
                                        <li class="nav-item {{ Request::is('success-stories') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('success-stories') }}">Success
                                                Stories</a>
                                        </li>
                                        <li class="nav-item {{ Request::is('business-ideas') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('business-ideas') }}">Business
                                                ideas</a>
                                        </li>
                                        <li class="nav-item {{ Request::is('business-news') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('business-news') }}">Business News</a>
                                        </li>


                                        <li class="nav-item {{ Request::is('courses-category') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('courses-category') }}">Course</a>
                                        </li>
                                        <li class="nav-item {{ Request::is('resources') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('resources') }}">Resources</a>
                                        </li>
                                        <li class="nav-item {{ Request::is('books') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('books') }}">Books</a>
                                        </li>
                                        <li class="nav-item {{ Request::is('become-contributor') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('become.contributor') }}">Become a
                                                Contributor</a>
                                        </li>
                                        @if (auth()->check())
                                            <li class="nav-item {{ Request::is('user.dashboard') ? 'active' : '' }}">
                                                <a class="nav-link"
                                                    href="{{ route('user.dashboard') }}">Dashboard</a>
                                            </li>
                                            <li class="nav-item {{ Request::is('user.dashboard') ? 'active' : '' }}">
                                                <a class="nav-link" href="{{ route('logout') }}"
                                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                    <i class="fas fa-sign-out-alt"></i></a>
                                            </li>
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                                class="d-none">
                                                @csrf
                                            </form>
                                            </a>
                                            </li>
                                            @if (Session::has('original_admin_id'))
                                                <a href="{{ route('admin.users.endImpersonation') }}"
                                                    class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-blue-600 rounded-lg focus:outline-none focus:shadow-outline-gray">

                                                    <span>Admin dash</span>
                                                </a>
                                            @endif
                                        @else
                                            <li class="nav-item {{ Request::is('login') ? 'active' : '' }}">
                                                <a class="nav-link" href="{{ route('login') }}">Login</a>
                                            </li>
                                        @endif


                                    </ul>
                                </div>
                                <div class="binduz-er-navbar-btn d-flex">
                                    <div class="binduz-er-widget d-flex">
                                        {{-- @if (auth()->check())
                                            <a href="{{ route('user.dashboard') }}"
                                                class="{{ Request::is('user.dashboard') ? 'active' : '' }}"> <i
                                                    class="fas fa-tachometer-alt"></i></a>
                                            <a href="{{ route('logout') }}"
                                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                <i class="fas fa-sign-out-alt"></i>
                                            </a>
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                                class="d-none">
                                                @csrf
                                            </form>
                                        @else
                                            <a href="{{ route('login') }}"
                                                class="{{ Request::is('login') ? 'active' : '' }}">
                                                <i class="far fa-user"></i>
                                            </a>
                                        @endif --}}
                                        <a class="binduz-er-news-search-open" href="#"><i
                                                class="far fa-search"></i></a>
                                    </div>
                                    <span class="binduz-er-toggle-btn binduz-er-news-canvas_open d-block d-lg-none">
                                        <i class="fal fa-bars"></i>
                                    </span>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
@endif

<!--====== BINDUZ HEADER PART ENDS ======-->

{{--
@if (!Route::is(['index']))
    <!--====== OFFCANVAS MENU PART START ======-->

    <div class="binduz-er-news-off_canvars_overlay"></div>
    <div class="binduz-er-news-offcanvas_menu">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="binduz-er-news-offcanvas_menu_wrapper">
                        <div class="binduz-er-news-canvas_close">
                            <a href="javascript:void(0)"><i class="fal fa-times"></i></a>
                        </div>
                        <div class="binduz-er-news-header-social">
                            <ul class="text-center">
                                <li><a href="#">facebook</a></li>
                                <li><a href="#">Twitter</a></li>
                                <li><a href="#">Skype</a></li>
                            </ul>
                        </div>
                        <div id="menu" class="text-left ">
                            <ul class="binduz-er-news-offcanvas_main_menu">
                                <li class="binduz-er-news-menu-item-has-children binduz-er-news-active">
                                    <a href="{{ route('index') }}">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('interviews') }}">Interviews </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('success-stories') }}">Sucess Stories</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('business-ideas') }}">Business ideas</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('blogs') }}"> Blogs</a>
                                </li>
                                <li class="binduz-er-news-menu-item-has-children">
                                    <a href="{{ route('about-us') }}"> About</a>
                                </li>
                                <li class="binduz-er-news-menu-item-has-children">
                                    <a href="{{ route('contact-us') }}"> Contact</a>
                                </li>
                            </ul>
                        </div>
                        <div class="binduz-er-news-offcanvas_footer">
                            <div class="binduz-er-news-logo text-center mb-30 mt-30">
                                <a href="{{ route('index') }}">
                                    <img src="{{ URL::asset('/assets_frontend/images/logo.jpeg')}}" alt="">
                                </a>
                            </div>
                            <p>I’m Michal Škvarenina, a multi-disciplinary designer currently working at Wild and as a
                                freelance designer.</p>
                            <ul>
                                <li><i class="fas fa-phone"></i> +212 34 45 45 98</li>
                                <li><i class="fas fa-home"></i> Angle Bd Abdelmoumen & rue soumaya, Résidence</li>
                                <li><i class="fas fa-envelope"></i> hello@example.com</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--====== OFFCANVAS MENU PART ENDS ======-->

    <!--====== SEARCH PART START ======-->

    <div class="binduz-er-news-search-box">
        <div class="binduz-er-news-search-header">
            <div class=" container mt-60">
                <div class="row">
                    <div class=" col-6">
                        <img src="{{ URL::asset('/assets_frontend/images/logo.jpeg')}}" alt=""> <!-- search title -->
                    </div>
                    <div class=" col-6">
                        <div class="binduz-er-news-search-close float-end">
                            <button class="binduz-er-news-search-close-btn">Close <span></span><span></span></button>
                        </div> <!-- search close -->
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
        </div> <!-- search header -->
        <div class="binduz-er-news-search-body">
            <div class=" container">
                <div class="row">
                    <div class=" col-lg-12">
                        <div class="binduz-er-news-search-form">
                            <form action="#">
                                <input type="text" placeholder="Search for Products">
                                <button><i class="fa fa-search"></i></button>
                            </form>
                        </div>
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
        </div> <!-- search body -->
    </div>

    <!--====== SEARCH PART ENDS ======-->

    <!--====== BINDUZ TOP HEADER PART START ======-->

    <div class="binduz-er-top-header-area-4 bg_cover d-none d-lg-block">
        <div class=" container">
            <div class="row align-items-center">
                <div class=" col-lg-6 col-md-7">
                    <div class="binduz-er-top-header-lang">
                        <div class="binduz-er-select-item">
                            <select id="cars">
                                <option value="volvo" selected>English</option>
                                <option value="saab">Bangla</option>
                                <option value="vw">Urdhu</option>
                                <option value="audi">Hindi</option>
                            </select>
                        </div>
                    </div>
                    <div class="binduz-er-top-header-weather">
                        <ul>
                            <li><a href="#"><i class="fal fa-cloud"></i> 22°F</a></li>
                            <li><a href="#"><i class="fal fa-cloud"></i> 22°F</a></li>
                        </ul>
                    </div>
                </div>
                <div class=" col-lg-6 col-md-5">
                    <div class="binduz-er-topbar-headline float-end">
                        <p><span><i class="fas fa-bolt"></i> Trending News:</span> <a href="#">Miranda halim was
                                viral
                                after finish his workout.</a></p>
                        <p><span><i class="fas fa-bolt"></i> Trending News:</span> <a href="#">Miranda halim was
                                viral
                                after finish his workout.</a></p>
                        <p><span><i class="fas fa-bolt"></i> Trending News:</span> <a href="#">Miranda halim was
                                viral
                                after finish his workout.</a>.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!--====== BINDUZ TOP HEADER PART ENDS ======-->

    <!--====== BINDUZ HEADER PART START ======-->

    <header class="binduz-er-header-area binduz-er-header-area-4">
        <div class="binduz-er-header-nav">
            <div class=" container">
                <div class="row">
                    <div class=" col-lg-12">
                        <div class="binduz-er-header-meddle-bar binduz-er-page d-flex justify-content-between">
                            <div class="binduz-er-logo">
                                <a href="#"><img src="{{ URL::asset('/assets_frontend/images/logo-6.jpeg')}}" alt=""></a>
                            </div>
                            <div class="navigation">
                                <nav class="navbar navbar-expand-lg">
                                    <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                                        <ul class="navbar-nav mr-auto">
                                            <li class="nav-item active">
                                                <a class="nav-link" href="{{ route('index') }}">Home </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="{{ route('interviews') }}">Interviews </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="{{ route('success-stories') }}">Sucess
                                                    Stories</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="{{ route('business-ideas') }}">Business
                                                    ideas</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('blogs') }}"> Blogs</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="{{ route('about-us') }}">About</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="{{ route('contact-us') }}">Contact</a>
                                            </li>


                                            @if (auth()->check())
                                            <li class="nav-item">
                                                <a class="nav-link" href="{{ route('user.dashboard') }}">Dashboard</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link"href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i>
                                                </a>
                                                <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                                class="d-none">
                                                @csrf
                                            </form>
                                            </li>


                                            @else
                                                <!-- User is NOT logged in, show login button -->
                                                <a href="{{ route('login') }}"><i class="far fa-user"></i></a>
                                            @endif
                                        </ul>
                                        <span
                                            class="binduz-er-toggle-btn binduz-er-news-canvas_open d-block d-lg-none">
                                            <i class="fal fa-bars"></i>
                                        </span>
                                    </div> <!-- navbar collapse -->

                                    <div class="binduz-er-navbar-btn d-flex align-items-center">
                                        <div class="binduz-er-search-btn d-none d-sm-block">
                                            <a class="binduz-er-news-search-open" href="#"><i
                                                    class="far fa-search"></i></a>
                                        </div>
                                        <span
                                            class="binduz-er-toggle-btn binduz-er-news-canvas_open d-block d-lg-none">
                                            <i class="fal fa-bars"></i>
                                        </span>
                                    </div>
                                </nav>
                            </div> <!-- navigation -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="binduz-er-breadcrumb-area">
        <div class=" container">
            <div class="row">
                <div class=" col-lg-12">
                    <div class="binduz-er-breadcrumb-box">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Archived</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!--====== BINDUZ HEADER PART ENDS ======-->
@endif --}}
