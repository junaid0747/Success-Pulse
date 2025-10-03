<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
    <!--====== BINDUZ VIDEO POST PART START ======-->

    <section class="binduz-er-video-post-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="binduz-er-video-post-topbar">
                        <div class="binduz-er-video-post-title">
                            <h3 class="binduz-er-title">Course Categories</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-content" id="pills-tabContent-2">
                <div class="tab-pane fade show active" id="pills-21" role="tabpanel" aria-labelledby="pills-21-tab">
                    <div class="container my-5">
                        <h2 class="text-primary fw-bold"></h2>
                        <p>Choose the course according to your requirements.</p>

                        <div class="row g-4">
                            @foreach ($courseSubcategories as $subcategories)
                                <div class="col-md-4">
                                    <a href="{{ route('courses',$subcategories->id) }}" class="text-decoration-none text-dark">
                                        <div class="category-card">
                                            <div class="category-icon">📊</div>
                                            <h5>{{ $subcategories->name ?? 'Accounting and Finance' }}</h5>
                                            <p>(Total courses: {{ $subcategories->courses_count ?? '0' }})</p>
                                        </div>
                                    </a>
                                </div>
                            @endforeach


                        </div>

                        {{-- <div class="mt-4">
                            <a href="#" class="btn btn-view">VIEW ALL COURSES</a>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
