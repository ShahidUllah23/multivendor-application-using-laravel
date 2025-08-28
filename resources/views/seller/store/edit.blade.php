@extends('seller.layouts.layout')

@section('seller.page.title')
    Edit Store
@endsection

@section('seller_layout')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0 py-2 d-flex align-items-center">
                            <i class="bi bi-pencil-square me-2 fs-5"></i> Edit Store: <span
                                class="ms-1">{{ $store->store_name }}</span>
                        </h4>
                    </div>
                    <div class="card-body p-4 bg-light">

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

                        {{-- Error Messages --}}
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start gap-2"
                                role="alert">
                                <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                                <div>
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('update.store', $store->id) }}" method="POST" class="mt-3">
                            @csrf
                            @method('PUT')

                            {{-- Store Name --}}
                            <div class="mb-4">
                                <label for="store_name" class="form-label fw-semibold">Store Name</label>
                                <input type="text"
                                    class="form-control form-control-lg shadow-sm rounded-3 @error('store_name') is-invalid @enderror"
                                    name="store_name" id="store_name" placeholder="e.g., Khan's Store"
                                    value="{{ old('store_name', $store->store_name) }}">
                                @error('store_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Store Description --}}
                            <div class="mb-4">
                                <label for="details" class="form-label fw-semibold">Store Description</label>
                                <textarea name="details" id="details" rows="5"
                                    class="form-control form-control-lg shadow-sm rounded-3 @error('details') is-invalid @enderror"
                                    placeholder="Describe your store...">{{ old('details', $store->details) }}</textarea>
                                @error('details')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Slug --}}
                            <div class="mb-4">
                                <label for="slug" class="form-label fw-semibold">Store Slug</label>
                                <input type="text"
                                    class="form-control form-control-lg shadow-sm rounded-3 @error('slug') is-invalid @enderror"
                                    name="slug" id="slug" placeholder="e.g., khan-store"
                                    value="{{ old('slug', $store->slug) }}">
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Buttons --}}
                            <div class="d-flex flex-wrap gap-3 pt-3">
                                <button type="submit" class="btn btn-primary btn-lg rounded-3 shadow px-4">
                                    <i class="bi bi-save me-1"></i> Update Store
                                </button>
                                <a href="{{ route('vendor.store.manage') }}"
                                    class="btn btn-secondary btn-lg rounded-3 shadow px-4">
                                    <i class="bi bi-arrow-left-circle me-1"></i> Cancel
                                </a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
