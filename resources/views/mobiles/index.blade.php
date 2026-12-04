
@extends('layout')

@section('content')

<div class="p-5 mb-4 bg-primary text-white rounded">
    <h1>Welcome to Mobile Shop</h1>
    <p class="lead">Find your favourite smartphones at the best prices.</p>
    @auth
    <a href="/mobiles/create" class="btn btn-light"> Add New Mobile </a>
    @endauth
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="/mobiles" method="GET" class="row g-2">

            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search Mobile" value="{{ request('search') }}">
            </div>

            <div class="col-md-4">
                <select name="brand_id" class="form-select">
                    <option value="">All Brands</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}"
                            {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->brand_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <button class="btn btn-primary">Search</button>
                <a href="/mobiles" class="btn btn-secondary">Clear</a>
            </div>

        </form>

    </div>
</div>

<div class="d-flex justify-content-between mb-3">
    <h3>Available Mobiles</h3>
</div>

<div class="row">
    @forelse($mobiles as $mobile)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $mobile->mobile_name }}</h5>
                    <span class="badge bg-primary"> {{ $mobile->brand->brand_name }} </span>

                    <h4 class="text-success mt-3"> ₹{{ number_format($mobile->price, 2) }} </h4>
                    <p class="mb-1">RAM: {{ $mobile->ram }}</p>
                    <p class="mb-1">Storage: {{ $mobile->storage }}</p>
                    <p>Quantity: {{ $mobile->quantity }}</p>

                    @if($mobile->quantity > 0)
                        <form action="/cart/add/{{ $mobile->id }}" method="POST">
                            @csrf
                            <button class="btn btn-success w-100"> Add to Cart</button>
                        </form>
                    @else
                        <button class="btn btn-secondary w-100" disabled>Out of Stock</button>
                    @endif
                    @auth
                    @if(request('brand_id'))
                        <div class="d-flex gap-2 mt-2">
                            <a href="/mobiles/{{ $mobile->id }}/edit" class="btn btn-warning btn-sm w-50"> Edit</a>

                            <form action="/mobiles/{{ $mobile->id }}" method="POST" class="w-50" onsubmit="return confirm('Delete this mobile?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm w-100">Delete </button>
                            </form>
                        </div>
                    @endif
                    @endauth
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">No mobiles found.</div>
        </div>
    @endforelse
</div>
@endsection
