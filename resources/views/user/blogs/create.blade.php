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

                        <div class="binduz-er-contact-us-box">
                            <form method="POST" action="{{ route('user.blogs.store') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="binduz-er-contact-title">
                                    <h4 class="binduz-er-title">Create Blog</h4>
                                </div>



                                <div class="row">
                                    <div class="col-lg-12">
                                        <label>Upload Image</label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <span class="btn btn-default btn-file">
                                                    Browse… <input type="file" name="image" value="{{ old('image') }}"
                                                        class="img-input " data-target="#preview-main">
                                                </span>
                                            </span>
                                            <input type="text" name="image" class="form-control" readonly>

                                        </div>
                                        <img id="preview-main" class="img-preview" />
                                        @error('image')
                                            <span class="text-xs text-danger dark:text-red-400">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class=" col-lg-6">
                                        <div class="binduz-er-input-box">
                                            <input type="text" name="title" value="{{ old('title') }}"
                                                placeholder="Enter full title">
                                            <i class="fal fa-user"></i>
                                        </div>
                                        @error('title')
                                            <span class="text-xs text-danger dark:text-red-400">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    @include('user.components.category-subcategory-select')
                                    <div class=" col-lg-6">
                                        <div class="binduz-er-input-box binduz-er-select-item">
                                            <select name="region">
                                                <option data-display="Select region">Select Your Region</option>
                                                <option value="North America"
                                                    {{ old('region') === 'North America' ? 'selected' : '' }}>North America
                                                </option>
                                                <option value="Europe" {{ old('region') === 'Europe' ? 'selected' : '' }}>
                                                    Europe</option>
                                                <option value="Asia" {{ old('region') === 'Asia' ? 'selected' : '' }}>
                                                    Asia</option>
                                                <option value="Africa" {{ old('region') === 'Africa' ? 'selected' : '' }}>
                                                    Africa</option>
                                                <option value="South America"
                                                    {{ old('region') === 'South America' ? 'selected' : '' }}>South America
                                                </option>
                                            </select>
                                            <i class="fal fa-arrow-down"></i>
                                        </div>
                                        @error('region')
                                            <span class="text-xs text-danger dark:text-red-400">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class=" col-lg-12">
                                        <div class="binduz-er-input-box">
                                            <input type="text" name="video_link" placeholder="Enter youtube video link">
                                            <i class="fal fa-user"></i>
                                        </div>
                                        @error('video_link')
                                            <span class="text-xs text-danger dark:text-red-400">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class=" col-lg-12">
                                        <div class="binduz-er-input-box">
                                            <textarea name="content_one" id="#" cols="30" rows="10" placeholder="Enter content One">{{ old('content_one') }}</textarea>
                                            <i class="fal fa-pencil"></i>
                                        </div>
                                        @error('content_one')
                                            <span class="text-xs text-danger dark:text-red-400">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class=" col-lg-12">
                                        <div class="binduz-er-input-box">
                                            <textarea name="content_two" id="#" cols="30" rows="10" placeholder="Enter content Two">{{ old('content_two') }}</textarea>
                                            <i class="fal fa-pencil"></i>
                                        </div>
                                        @error('content_two')
                                            <span class="text-xs text-danger dark:text-red-400">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-lg-6">
                                        <label>Upload Content Image One</label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <span class="btn btn-default btn-file">
                                                    Browse… <input type="file" name="content_one_image" class="img-input"
                                                        data-target="#preview-content-one">
                                                </span>
                                            </span>
                                            <input type="text" name="content_one_image"
                                                value="{{ old('content_one_image') }}" class="form-control" readonly>
                                        </div>
                                        <img id="preview-content-one" class="img-preview" />
                                        @error('content_one_image')
                                            <span class="text-xs text-danger dark:text-red-400">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-lg-6">
                                        <label>Upload Content Image Two</label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <span class="btn btn-default btn-file">
                                                    Browse… <input type="file" name="content_two_image" class="img-input"
                                                        data-target="#preview-content-two">
                                                </span>
                                            </span>
                                            <input type="text" name="content_two_image"
                                                value="{{ old('content_two_image') }}" class="form-control" readonly>
                                        </div>
                                        <img id="preview-content-two" class="img-preview" />
                                        @error('content_two_image')
                                            <span class="text-xs text-danger dark:text-red-400">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <button type="submit" class="binduz-er-main-btn">Submit Request</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--====== BINDUZ AUTHOR USER PART ENDS ======-->
@endsection
