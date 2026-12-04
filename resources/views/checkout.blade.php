
@extends('layout')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-10">

        <h2 class="mb-4">Checkout and Generate Bill</h2>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Mobile</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($cart as $item)
                                        <tr>
                                            <td>{{ $item['name'] }}</td>
                                            <td>₹{{ number_format($item['price'], 2) }}</td>
                                            <td>{{ $item['quantity'] }}</td>
                                            <td>₹{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <hr>
                        <h4 class="text-success text-end">Grand Total: ₹{{ number_format($total, 2) }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Customer Details</h5>
                    </div>

                    <div class="card-body">
                        <form action="/checkout" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Customer Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" pattern="[0-9]{10}" title="Enter 10 digit phone number" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="4" required>{{ old('address') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-success w-100">Confirm Order and Generate Bill</button>

                            <a href="/cart" class="btn btn-secondary w-100 mt-2"> Back to Cart</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
