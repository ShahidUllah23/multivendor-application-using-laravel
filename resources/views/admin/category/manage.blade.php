@extends('admin.layouts.layout')
@section('admin_page_title')
Manage Category Page - Admin Panel
@endsection
@section('admin_layout')
  <div class="row">
		<div class="col-12">
			<div class="card">
				<div class="card-header">
					<h5 class="card-title mb-0">All Categories</h5>
				</div>
        @if (session('message'))
						<div class="alert alert-success alert-dismissible my-2 fade show" role="alert">
							{{ session('message') }}
						</div>
					@endif
				<div class="card-body">
          
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Category Name</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($categories as $cat)
                <tr>
                  <td>{{$cat->id}}</td>
                  <td>{{$cat->category_name}}</td>
                  <td class="d-flex gap-2">
                    <a href="{{ route('show.cat', $cat->id) }}" class="btn btn-info">Edit</a>
                    <form action="{{ route('delete.cat', $cat->id) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                  </td>
                </tr> 
                @endforeach
              </tbody>
            </table>
          </div>
				</div>
			</div>
    </div>
  </div>
@endsection