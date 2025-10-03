 <!--====== BINDUZ FOOTER PART START ======-->

 <footer class="binduz-er-footer-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="binduz-er-footer-widget-style-1">
                            <div class="binduz-er-footer-title">
                                <h3 class="binduz-er-title">Content</h3>
                            </div>
                            <div class="binduz-er-footer-menu-list">
                                <ul>
                                    <li><a href="{{ route('interviews') }}">Interviews</a></li>
                                    <li><a href="{{ route('business-ideas') }}">Business Ideas</a></li>
                                    <li><a href="{{ route('success-stories') }}">Success Stories</a></li>
                                    <li><a href="{{ route('blogs') }}">Blogs</a></li>
                                    <li><a href="{{ route('about-us') }}">About Us</a></li>
                                    <li><a href="{{ route('contact-us') }}">Contact Us</a></li>
                                </ul>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6" id="subscribeForm">
                        <div class="binduz-er-footer-widget-style-1">
                            <div class="binduz-er-footer-title">
                                <h3 class="binduz-er-title">Newsletter</h3>
                            </div>
                            <div class="binduz-er-footer-widget-form">
                                <form  method="POST" action="{{ route('newsletter-subscription') }}">
                                    @csrf
                                    <div class="binduz-er-input-box">
                                        <i class="fal fa-user"></i>
                                        <input type="text" name="name" placeholder="Enter your name">
                                    </div>
                                    <div class="binduz-er-input-box">
                                        <i class="fal fa-envelope"></i>
                                        <input type="email" name="email" placeholder="Enter email address" required>
                                        @error('email')
                                        <span class="text-xs text-danger dark:text-red-400">{{ $message }}</span>
                                    @enderror
                                    </div>
                                    <div class="binduz-er-input-box">
                                        <button type="submit"><i class="fal fa-paper-plane"></i> Subscribe Now</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="col-lg-4 col-md-6">
                        <div class="binduz-er-footer-widget-style-3">
                            <div class="binduz-er-footer-title">
                                <h3 class="binduz-er-title">Recent Feeds</h3>
                            </div>
                            <div class="binduz-er-footer-widget-feeds">
                                <div class="binduz-er-sidebar-latest-post-box">
                                    <div class="binduz-er-sidebar-latest-post-item">
                                        <div class="binduz-er-thumb">
                                            <img src="assets/images/latest-post-1.jpg" alt="latest">
                                        </div>
                                        <div class="binduz-er-content">
                                            <span><i class="fal fa-calendar-alt"></i> 24th February 2020</span>
                                            <h4 class="binduz-er-title"><a href="#">Sparks of inspiration to the new trend 2021</a></h4>
                                        </div>
                                    </div>
                                    <div class="binduz-er-sidebar-latest-post-item">
                                        <div class="binduz-er-thumb">
                                            <img src="assets/images/latest-post-2.jpg" alt="latest">
                                        </div>
                                        <div class="binduz-er-content">
                                            <span><i class="fal fa-calendar-alt"></i> 24th February 2020</span>
                                            <h4 class="binduz-er-title"><a href="#">Career certificates and more ways we're </a></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
            <div class="col-lg-3">
                <div class="binduz-er-footer-widget-info">
                    <div class="binduz-er-logo">
                        <a href="#"><img src="{{ $navLogo ?? URL::asset('/assets_frontend/images/logo.jpeg')}}" alt=""></a>
                    </div>
                    <div class="binduz-er-text">
                        <p>Lorem ipsum dolor sit amet, consec tetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspend isse ultrices gravida.</p>
                    </div>
                    <div class="binduz-er-social">
                        <ul>
                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fab fa-behance"></i></a></li>
                            <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="binduz-er-back-to-top">
        <p>BACK TO TOP <i class="fal fa-long-arrow-right"></i></p>
    </div>
</footer>
<div class="binduz-er-footer-copyright-area">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="binduz-er-copyright-text">
                    <p>Copyright By@<span>SuccessPulse</span> - 2025</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="binduz-er-copyright-menu float-lg-end float-none">
                    <ul>
                        <li><a href="{{ route('privacy-policy') }}">Privacy & Policy</a></li>
                        {{-- <li><a href="#">Claim A Report</a></li>
                        <li><a href="#">Careers</a></li> --}}
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!--====== BINDUZ FOOTER PART ENDS ======-->

<!--====== BINDUZ BACK TO TOP PART START ======-->

<div class="binduz-er-back-to-top">
    <p>BACK TO TOP <i class="fal fa-long-arrow-right"></i></p>
</div>

<!--====== BINDUZ BACK TO TOP PART ENDS ======-->
