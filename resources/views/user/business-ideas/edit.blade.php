@extends('layout.mainlayout')

@section('content')
    <section class="binduz-er-author-item-area pb-20">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    @include('layout.partials.sidebar_user')
                </div>
                <div class="col-lg-9">
                    <div class="binduz-er-recent-news-box">
                        <div class="binduz-er-contact-us-box">
                            <form method="POST" action="{{ route('user.business.ideas.update', $businessIdeas->id) }}"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="binduz-er-contact-title">
                                    <h4 class="binduz-er-title">Edit Business Idea</h4>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12">
                                        <label>Upload Image</label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <span class="btn btn-default btn-file">
                                                    Browse… <input type="file" name="image" class="img-input"
                                                        data-target="#preview-main">
                                                </span>
                                            </span>
                                            <input type="text" name="image" class="form-control" readonly>
                                        </div>
                                        <img id="preview-main" class="img-preview"
                                            src="{{ asset($businessIdeas->image) }}" />
                                        @error('image')
                                            <span class="text-xs text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="binduz-er-input-box">
                                            <input type="text" name="title"
                                                value="{{ old('title', $businessIdeas->title) }}"
                                                placeholder="Enter full title">
                                            <i class="fal fa-user"></i>
                                        </div>
                                        @error('title')
                                            <span class="text-xs text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="binduz-er-input-box binduz-er-select-item">
                                            <select name="category_id">

                                                @foreach ($categories as $cat)
                                                    <option value="{{ $cat->id }}"
                                                        {{ old('category_id', $businessIdeas->category_id) === $cat->id ? 'selected' : '' }}>
                                                        {{ $cat->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <i class="fal fa-arrow-down"></i>
                                        </div>
                                        @error('category_id')
                                            <span class="text-xs text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="binduz-er-input-box binduz-er-select-item">
                                            <select name="subcategory_id">

                                                @foreach ($subcategories as $subCat)
                                                    <option value="{{ $subCat->id }}"

                                                        {{ old('subcategory_id', $businessIdeas->subcategory_id) === $subCat->id ? 'selected' : '' }}>
                                                        {{ $subCat->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <i class="fal fa-arrow-down"></i>
                                        </div>
                                        @error('subcategory_id')
                                            <span class="text-xs text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class=" col-lg-6">
                                        <div class="binduz-er-input-box binduz-er-select-item">
                                            <select name="region">
                                                <option value="North America"
                                                    {{ old('region', $businessIdeas->region) === 'North America' ? 'selected' : '' }}>
                                                    North America</option>
                                                <option value="Europe"
                                                    {{ old('region', $businessIdeas->region) === 'Europe' ? 'selected' : '' }}>
                                                    Europe</option>
                                                <option value="Asia"
                                                    {{ old('region', $businessIdeas->region) === 'Asia' ? 'selected' : '' }}>
                                                    Asia</option>
                                                <option value="Africa"
                                                    {{ old('region', $businessIdeas->region) === 'Africa' ? 'selected' : '' }}>
                                                    Africa</option>
                                                <option value="South America"
                                                    {{ old('region', $businessIdeas->region) === 'South America' ? 'selected' : '' }}>
                                                    South America</option>
                                            </select>
                                            <i class="fal fa-arrow-down"></i>
                                        </div>
                                        @error('region')
                                            <span class="text-xs text-danger dark:text-red-400">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-lg-12 mt-3">
                                        <input type="file" class="form-control" id="customFile" name="document"
                                            onchange="displayFileName(this)" />

                                        @error('document')
                                            <span class="text-xs text-danger">{{ $message }}</span>
                                        @enderror

                                        @if(!empty($businessIdeas->document))
                                            <p class="mt-2">Current File:
                                                <a href="{{ $businessIdeas->document }}" target="_blank">
                                                    {{ $businessIdeas->document }}
                                                </a>
                                            </p>
                                        @endif

                                        <p id="fileName" class="mt-2"></p>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="binduz-er-input-box">
                                            <textarea name="content" cols="30" rows="10" placeholder="Enter content One">{{ old('content', $businessIdeas->content) }}</textarea>
                                            <i class="fal fa-pencil"></i>
                                        </div>
                                        @error('content')
                                            <span class="text-xs text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <button type="submit" class="binduz-er-main-btn">Update Business Idea</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


@endsection
