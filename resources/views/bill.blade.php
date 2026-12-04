
@extends('layout')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card shadow-sm" id="invoice">
            <div class="card-body p-4">

                <div class="row">
                    <div class="col-6">
                        <h2 class="text-primary fw-bold">Mobile Shop</h2>
                        <p class="text-muted">Online Mobile Shopping Store</p>
                    </div>

                    <div class="col-6 text-end">
                        <h2>INVOICE</h2>
                        <p class="mb-1"> <strong>Bill Number:</strong> {{ $order->id }}</p>
                        <p><strong>Bill Date:</strong> {{ $order->order_date }}</p>
                    </div>
                </div>

                <hr>
                <h5 class="bg-light p-2">Customer Details</h5>

                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Name:</strong>{{ $order->customer->name }}</p>
                        <p><strong>Email:</strong>{{ $order->customer->email }}</p>
                    </div>

                    <div class="col-md-6">
                        <p><strong>Phone:</strong>{{ $order->customer->phone }}</p>
                        <p><strong>Address:</strong>{{ $order->customer->address }}</p>
                    </div>
                </div>

                <hr>

                <h5 class="bg-light p-2">Purchased Items</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Mobile Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Amount</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->mobile->mobile_name }}</td>
                                    <td>₹{{ number_format($item->mobile->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>₹{{ number_format($item->mobile->price * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-end">
                    <h3 class="text-success">Grand Total: ₹{{ number_format($order->total_amount, 2) }}</h3>

                    <p><strong>Status:</strong>
                        <span class="badge bg-success">{{ $order->status }}</span>
                    </p>

                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <a href="/mobiles" class="btn btn-primary">Continue Shopping</a>
                    <button onclick="window.print()" class="btn btn-dark">Print Bill</button>
                </div>

                <div class="text-center mt-4">
                    <p class="text-muted">Thank you for shopping with us!</p>
                </div>

            </div>
        </div>

    </div>
</div>

<style>
@media print {
    nav, footer, .btn {
        display: none !important;
    }

    body {
        background: white !important;
    }

    #invoice {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>

@endsection
