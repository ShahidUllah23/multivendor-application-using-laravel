@extends('seller.layouts.layout')

@section('seller.page.title')
    Manage Products
@endsection

@section('seller_layout')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0 py-2">
                            <i class="bi bi-box-seam me-2"></i> Products List
                        </h5>
                    </div>
                    <div class="card-body p-4">

                        {{-- Success Message --}}
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center"
                                role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        {{-- Empty State --}}
                        @if ($products->isEmpty())
                            <div class="alert alert-info text-center">
                                No products found. <a href="{{ route('vendor.product') }}" class="alert-link">Add a new
                                    product</a>.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Product</th>
                                            <th>SKU</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                            <th>Store Info</th>
                                            <th>Status</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($products as $product)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $product->product_name }}</td>
                                                <td>{{ $product->sku }}</td>
                                                <td>
                                                    @if ($product->discounted_price)
                                                        <span class="text-danger fw-bold">
                                                            ${{ $product->discounted_price }}
                                                        </span>
                                                        <span class="text-muted text-decoration-line-through">
                                                            ${{ $product->regular_price }}
                                                        </span>
                                                    @else
                                                        ${{ $product->regular_price }}
                                                    @endif
                                                </td>
                                                <td>{{ $product->stock_quantity }}</td>
                                                <td>
                                                    @if ($product->store)
                                                        <strong>{{ $product->store->store_name }}</strong><br>
                                                        <small class="text-muted">{{ $product->store->slug }}</small><br>
                                                        <small>{{ Str::limit($product->store->details, 40) }}</small>
                                                    @else
                                                        <span class="text-muted">N/A</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge bg-{{ $product->status == 'active' ? 'success' : 'secondary' }}">
                                                        {{ ucfirst($product->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                                                        <a href="#" class="btn btn-info btn-sm">
                                                            <i class="bi bi-eye"></i> View
                                                        </a>
                                                        <a href="{{ route('vendor.product.edit', $product->id) }}"
                                                            class="btn btn-primary btn-sm">
                                                            <i class="bi bi-pencil"></i> Edit
                                                        </a>
                                                        <form action="{{ route('vendor.product.delete', $product->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Are you sure you want to delete this product?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm">
                                                                <i class="bi bi-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        <div class="text-end mt-4">
                            <a href="{{ route('vendor.product') }}" class="btn btn-success btn-lg rounded-3 shadow">
                                <i class="bi bi-plus-circle me-1"></i> Add New Product
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
