@extends('admin.layouts.layout')
@section('admin_page_title')
    Create Default Attributes - Admin Panel
@endsection
@section('admin_layout')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">reate Default Attributes</h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (session('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('message') }}
                        </div>
                    @endif

                    <form action="{{ route('attribute.create') }}" method="POST">
                        @csrf
                        <label for="attribute_name" class="fw-bold mb-2">Give Name of Your Attribute</label>
                        <input type="text" class="form-control" name="attribute_name" placeholder="XL">

                        <button type="submit" class="btn btn-primary w-100 mt-2">Add Attribute</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
