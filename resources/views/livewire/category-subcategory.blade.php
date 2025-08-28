<div class="row mb-3">
    <div class="col-md-6">
        <label for="category_id" class="form-label fw-semibold">Category</label>
        <select name="category_id" class="form-select" wire:model.live="selectedCategory">
            <option value="">-- Select Category --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->category_name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label for="subcategory_id" class="form-label fw-semibold">Subcategory</label>
        <select name="subcategory_id" class="form-select">
            <option value="">-- Select Subcategory --</option>
            @foreach ($subcategories as $subcategory)
                <option value="{{ $subcategory->id }}">{{ $subcategory->subcategory_name }}</option>
            @endforeach
        </select>
    </div>
</div>
