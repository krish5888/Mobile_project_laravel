@extends('layout')
@section('content')
<h2 class="mb-4">Order History</h2>
@forelse($orders as $order)
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Order #{{ $order->id }}</h5>
                <span class="badge bg-light text-dark">{{ $order->status }}</span>
            </div>
        </div>
        <div class="card-body">
            <h5 class="mb-3">Customer Information</h5>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Name:</strong>{{ $order->customer->name }}</p>
                    <p><strong>Email:</strong> {{ $order->customer->email }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Phone:</strong>{{ $order->customer->phone }}</p>
                    <p><strong>Address:</strong>{{ $order->customer->address }}</p>
                </div>
            </div>
            <hr>
            <h5 class="mb-3">Purchased Mobiles</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Mobile Name</th>
                            <th>Quantity</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->mobile->mobile_name }}</td>
                                <td>{{ $item->quantity }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <hr>
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Order Date:</strong>{{ $order->order_date }}</p>
                    <p class="mb-0"><strong>Status:</strong>{{ $order->status }}</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h4 class="text-success">Total: ₹{{ number_format($order->total_amount, 2) }}</h4>
                    <a href="/bill/{{ $order->id }}"class="btn btn-primary">View / Print Bill</a>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-info text-center">
        <h5>No Orders Found!</h5>
        <p>You have not placed any orders yet.</p>
        <a href="/mobiles" class="btn btn-primary">Start Shopping</a>
    </div>

@endforelse

@endsection
