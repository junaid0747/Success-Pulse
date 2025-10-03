<!DOCTYPE html>
<html :class="{ 'theme-dark': dark }" x-data="data()" lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Success Pulse</title>
    <link rel="shortcut icon" href="{{ URL::asset('/assets_frontend/images/logo.jpeg') }}">

    @include('layout.partials.head_admin')

    <style>
        /* Tags  */

/* Add some styling to the selected tags list */
#selected-tags-container {
    margin-top: 10px;
}

#selected-tags-list {
    list-style: none;
    padding: 0;
    display: flex;
    flex-wrap: wrap;
}

.selected-tag {
    background-color: #3b82f6;
    color: white;
    margin: 5px;
    padding: 5px 10px;
    border-radius: 3px;
    display: flex;
    align-items: center;
}

.selected-tag button {
    background: transparent;
    color: white;
    border: none;
    margin-left: 5px;
    cursor: pointer;
}

.selected-tag button:hover {
    background-color: red;
}
    </style>
</head>

<body>

    <div class="flex h-screen bg-gray-50 dark:bg-gray-900" :class="{ 'overflow-hidden': isSideMenuOpen }">
        @if (!Route::is(['login', 'register','otp.verify.form', 'forgot-password', 'lock-screen', 'error-404', 'error-500']))
            @include('layout.partials.sidebar_admin')
        @endif

        <div class="flex flex-col flex-1 w-full">
            @if (!Route::is(['login', 'register', 'otp.verify.form','forgot-password', 'lock-screen', 'error-404', 'error-500']))
                @include('layout.partials.nav_admin')
            @endif

            @yield('content')
        </div>
    </div>
    @include('layout.partials.footer_admin-scripts')
</body>

</html>
