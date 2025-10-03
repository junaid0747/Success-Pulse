<div class=" col-lg-6">
    <div class="binduz-er-input-box binduz-er-select-item">
        <select name="category_id" id="categorySelect">
            <option data-display="Select category">category</option>
            @foreach ($category as $cat)
                <option value="{{ $cat->id }}"
                    {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        <i class="fal fa-arrow-down"></i>
    </div>
    @error('category_id')
        <span class="text-xs text-danger dark:text-red-400">{{ $message }}</span>
    @enderror
</div>
<div class=" col-lg-6">
    <div class="binduz-er-input-box binduz-er-select-item">
        <select name="subcategory_id" id="subcategorySelect1">
            <option value="">Select Subcategory</option>
        </select>
        <i class="fal fa-arrow-down"></i>
    </div>
    @error('subcategory_id')
        <span class="text-xs text-danger dark:text-red-400">{{ $message }}</span>
    @enderror
</div>
