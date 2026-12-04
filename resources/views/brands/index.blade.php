
@extends('layout')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Manage Brands</h4>
    </div>

    <div class="card-body">
        <!-- <form action="/brands" method="POST" class="row g-2 mb-4">
            @csrf

            <div class="col-md-9">
                <input type="text" name="brand_name" class="form-control" placeholder="Enter Brand Name" required>
            </div>
            <div class="col-md-3">
                <button class="btn btn-success w-100">Add Brand</button>
            </div>
        </form> -->
        @auth
        <form action="/brands" method="POST" class="row g-2 mb-4">
        @csrf

        <div class="col-md-9">
            <input type="text" name="brand_name" class="form-control" placeholder="Enter Brand Name" required>
        </div>

        <div class="col-md-3">
            <button class="btn btn-success w-100">Add Brand</button>
        </div>
        </form>
        @endauth

        <h5>Available Brands</h5>

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Brand Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($brands as $brand)
                    <tr>
                        <td>{{ $brand->id }}</td>
                        <td>
                            <a href="/mobiles?brand_id={{ $brand->id }}" class="text-decoration-none">{{ $brand->brand_name }}</a>
                        </td>
                        <!-- <td>
                            <form action="/brands/{{ $brand->id }}" method="POST" onsubmit="return confirm('Delete this brand?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td> -->

                        <td>
                        @auth
                        <form action="/brands/{{ $brand->id }}" method="POST" onsubmit="return confirm('Delete this brand?')">
                            @csrf
                            @method('DELETE')
                           <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                        @else
                        <span class="text-muted">Login required</span>
                         @endauth
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No brands added.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
