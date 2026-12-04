
@extends('layout')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Add New Mobile</h4>
            </div>

            <div class="card-body">
                <form action="/mobiles" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Mobile Name</label>
                        <input type="text" name="mobile_name" class="form-control" value="{{ old('mobile_name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Brand</label>
                        <select name="brand_id" class="form-select" required>
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}">
                                    {{ $brand->brand_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" name="price" class="form-control" min="1" step="0.01" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">RAM</label>
                            <input type="text" name="ram" class="form-control" placeholder="8 GB" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Storage</label>
                            <input type="text" name="storage" class="form-control" placeholder="128 GB" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" class="form-control" min="0" required>
                    </div>

                    <button class="btn btn-success">Save Mobile</button>
                    <a href="/mobiles" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
