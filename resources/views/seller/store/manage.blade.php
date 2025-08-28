@extends('seller.layouts.layout')

@section('seller.page.title')
    Manage Stores
@endsection

@section('seller_layout')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0 py-2">
                            <i class="bi bi-shop me-2"></i> All Stores Created By You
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

                        {{-- Error Messages --}}
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center"
                                role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        {{-- Empty State --}}
                        @if ($stores->isEmpty())
                            <div class="alert alert-info text-center">
                                No stores found. <a href="{{ route('vendor.store') }}" class="alert-link">Create a new
                                    store</a>.
                            </div>
                        @else
                            {{-- Stores Table --}}
                            <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Store Name</th>
                                            <th>Slug</th>
                                            <th>Store Description</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($stores as $store)
                                            <tr>
                                                <td>{{ $store->id }}</td>
                                                <td>{{ $store->store_name }}</td>
                                                <td>{{ $store->slug }}</td>
                                                <td>{{ Str::limit($store->details, 50) }}</td>
                                                <td>
                                                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                                                        <a href="{{ route('show.store', $store->id) }}"
                                                            class="btn btn-info btn-sm">
                                                            <i class="bi bi-eye"></i> View
                                                        </a>
                                                        <a href="{{ route('edit.store', $store->id) }}"
                                                            class="btn btn-primary btn-sm">
                                                            <i class="bi bi-pencil-square"></i> Edit
                                                        </a>
                                                        <form action="{{ route('delete.store', $store->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Are you sure you want to delete this store?')">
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
                            <a href="{{ route('vendor.store') }}" class="btn btn-success btn-lg rounded-3 shadow">
                                <i class="bi bi-plus-circle me-1"></i> Create New Store
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
