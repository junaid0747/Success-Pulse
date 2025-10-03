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
                            <form method="POST" action="{{ route('user.blogs.update', $blog->id) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="binduz-er-contact-title">
                                    <h4 class="binduz-er-title">Edit Blog</h4>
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
                                        <img id="preview-main" class="img-preview" src="{{ asset($blog->image) }}" />
                                        @error('image')
                                            <span class="text-xs text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="binduz-er-input-box">
                                            <input type="text" name="title" value="{{ old('title', $blog->title) }}" placeholder="Enter full title">
                                            <i class="fal fa-user"></i>
                                        </div>
                                        @error('title')
                                            <span class="text-xs text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="binduz-er-input-box binduz-er-select-item">
                                            <select name="category_id">
                                                <option>Select Category</option>
                                                @foreach ($categories as $cat)
                                                    <option value="{{ $cat->id }}" {{ old('category_id', $blog->category_id) == $cat->id ? 'selected' : '' }}>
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
                                                <option>Select Subcategory</option>
                                                @foreach ($subcategories as $subCat)
                                                    <option value="{{ $subCat->id }}" {{ old('subcategory_id', $blog->subcategory_id) == $subCat->id ? 'selected' : '' }}>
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
                                                <option value="North America" {{ old('region', $blog->region) === 'North America' ? 'selected' : '' }}>North America</option>
                                                <option value="Europe" {{ old('region', $blog->region) === 'Europe' ? 'selected' : '' }}>Europe</option>
                                                <option value="Asia" {{ old('region', $blog->region) === 'Asia' ? 'selected' : '' }}>Asia</option>
                                                <option value="Africa" {{ old('region', $blog->region) === 'Africa' ? 'selected' : '' }}>Africa</option>
                                                <option value="South America" {{ old('region', $blog->region) === 'South America' ? 'selected' : '' }}>South America</option>
                                            </select>
                                            <i class="fal fa-arrow-down"></i>
                                        </div>
                                        @error('region')
                                            <span class="text-xs text-danger dark:text-red-400">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="binduz-er-input-box">
                                            <textarea name="content_one" cols="30" rows="10" placeholder="Enter content One">{{ old('content_one', $blog->content_one) }}</textarea>
                                            <i class="fal fa-pencil"></i>
                                        </div>
                                        @error('content_one')
                                            <span class="text-xs text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="binduz-er-input-box">
                                            <textarea name="content_two" cols="30" rows="10" placeholder="Enter content Two">{{ old('content_two', $blog->content_two) }}</textarea>
                                            <i class="fal fa-pencil"></i>
                                        </div>
                                        @error('content_two')
                                            <span class="text-xs text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-lg-12">
                                        <label>Upload Content One Image</label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <span class="btn btn-default btn-file">
                                                    Browse… <input type="file" name="content_one_image" class="img-input"
                                                        data-target="#preview-content-one">
                                                </span>
                                            </span>
                                            <input type="text" name="content_one_image" class="form-control" readonly>
                                        </div>
                                        <img id="preview-content-one" class="img-preview" src="{{ asset($blog->content_one_image) }}" />
                                        @error('content_one_image')
                                            <span class="text-xs text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-lg-12">
                                        <label>Upload Content Two Image</label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <span class="btn btn-default btn-file">
                                                    Browse… <input type="file" name="content_two_image" class="img-input"
                                                        data-target="#preview-content-two">
                                                </span>
                                            </span>
                                            <input type="text" name="content_two_image" class="form-control" readonly>
                                        </div>
                                        <img id="preview-content-two" class="img-preview" src="{{ asset($blog->content_two_image) }}" />
                                        @error('content_two_image')
                                            <span class="text-xs text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <button type="submit" class="binduz-er-main-btn">Update Blog</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
