@extends('admin.layouts.layout')
@section('admin_page_title')
Manage Sub Category - Admin Panel
@endsection
@section('admin_layout')
  <div class="row">
		<div class="col-12">
			<div class="card">
				<div class="card-header">
					<h5 class="card-title mb-0">All Subcategories</h5>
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
                  <th>Subcategory</th>
                  <th>Category</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($subcategories as $subcat)
                <tr>
                  <td>{{$subcat->id}}</td>
                  <td>{{$subcat->subcategory_name}}</td>
                  <td>{{$subcat->category->category_name}}</td>
                  <td class="d-flex gap-2">
                    <a href="{{ route('show.subcat', $subcat->id) }}" class="btn btn-info">Edit</a>
                    <form action="{{ route('delete.subcat', $subcat->id) }}" method="POST">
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