<div class="binduz-er-populer-news-sidebar">

    <div class="binduz-er-archived-sidebar-about">
        <div class="binduz-er-user">
            <img src="{{ URL::asset('/assets_frontend/images/archived-about.png')}}" alt="">
            <div class="binduz-er-icon">
                <i class="fal fa-newspaper"></i>
            </div>

        </div>
        <span>Senior Reportar</span>
        <h4 class="binduz-er-title">Miranda H. Hilixer</h4>

    </div>

    <div class="binduz-er-populer-news-social binduz-er-author-page-social mt-40">
        <div class="binduz-er-popular-news-title">

        </div>
        <div class="binduz-er-sidebar">
            <ul class="binduz-er-sidebar-list">
                {{-- <li>
                    <a href="{{ route('user.profile') }}">
                        <i class="fas fa-user"></i> Profile
                    </a>
                </li> --}}
                <li>
                    <a href="{{ route('user.dashboard') }}">
                        <i class="fas fa-blog"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.blogs.index') }}">
                        <i class="fas fa-blog"></i> Blogs
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.business.ideas.index') }}">
                        <i class="fas fa-lightbulb"></i> Business Ideas
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.business.news.index') }}">
                        <i class="fas fa-lightbulb"></i> Business News
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.interviews.index') }}">
                        <i class="fas fa-lightbulb"></i> Interviews
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.success.stories.index') }}">
                        <i class="fas fa-lightbulb"></i> Success Stories
                    </a>
                </li>
                {{-- <li>
                    <a href="{{ route('user.interviews') }}">
                        <i class="fas fa-microphone"></i> Interviews
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.success.stories') }}">
                        <i class="fas fa-trophy"></i> Success Stories
                    </a>
                </li> --}}

            </ul>
        </div>

    </div>
</div>
