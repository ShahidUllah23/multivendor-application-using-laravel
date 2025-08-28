@extends('seller.layouts.layout')

@section('seller.page.title')
    Edit Product
@endsection

@section('seller_layout')
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title mb-0">Edit Product</h5>
                </div>

                <div class="card-body">
                    {{-- Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- Success --}}
                    @if (session('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('vendor.product.update', $product->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="product_name" class="form-control"
                                    value="{{ old('product_name', $product->product_name) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SKU</label>
                                <input type="text" name="sku" class="form-control"
                                    value="{{ old('sku', $product->sku) }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Store</label>
                                <select name="store_id" class="form-control">
                                    @foreach ($stores as $store)
                                        <option value="{{ $store->id }}"
                                            {{ $store->id == $product->store_id ? 'selected' : '' }}>
                                            {{ $store->store_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tax Rate</label>
                                <input type="number" name="tax_rate" class="form-control" step="0.01"
                                    value="{{ old('tax_rate', $product->tax_rate) }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Regular Price</label>
                                <input type="number" name="regular_price" class="form-control" step="0.01"
                                    value="{{ old('regular_price', $product->regular_price) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Discounted Price</label>
                                <input type="number" name="discounted_price" class="form-control" step="0.01"
                                    value="{{ old('discounted_price', $product->discounted_price) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Stock Quantity</label>
                                <input type="number" name="stock_quantity" class="form-control"
                                    value="{{ old('stock_quantity', $product->stock_quantity) }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Stock Status</label>
                                <select name="stock_status" class="form-control">
                                    <option value="in_stock" {{ $product->stock_status == 'in_stock' ? 'selected' : '' }}>
                                        In Stock</option>
                                    <option value="out_of_stock"
                                        {{ $product->stock_status == 'out_of_stock' ? 'selected' : '' }}>Out of Stock
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Slug</label>
                                <input type="text" name="slug" class="form-control"
                                    value="{{ old('slug', $product->slug) }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Visibility</label>
                                <select name="visibility" class="form-control">
                                    <option value="visible" {{ $product->visibility == 'visible' ? 'selected' : '' }}>
                                        Visible</option>
                                    <option value="hidden" {{ $product->visibility == 'hidden' ? 'selected' : '' }}>Hidden
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-control">
                                    <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>
                                        Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control"
                                value="{{ old('meta_title', $product->meta_title) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="2">{{ old('meta_description', $product->meta_description) }}</textarea>
                        </div>

                        {{-- Livewire Category/Subcategory --}}
                        <livewire:category-subcategory :selectedCategory="$product->category_id" :selectedSubcategory="$product->subcategory_id" />

                        <button type="submit" class="btn btn-primary w-100 mt-3">Update Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
