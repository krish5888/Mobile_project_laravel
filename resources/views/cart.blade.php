
@extends('layout')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">My Shopping Cart</h4>
    </div>

    <div class="card-body">
        @if(count($cart) > 0)

            <div class="table-responsive">
                <table class="table table-bordered table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>Mobile</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($cart as $id => $item)
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td>₹{{ number_format($item['price'], 2) }}</td>
                                <td>
                                    <form action="/cart/update/{{ $id }}" method="POST" class="d-flex gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}"min="1" max="{{ $item['stock'] }}" class="form-control" style="width:80px" required>

                                        <button class="btn btn-primary btn-sm">Update</button>
                                    </form>
                                </td>

                                <td>
                                    ₹{{ number_format($item['price'] * $item['quantity'], 2) }}
                                </td>

                                <td>
                                    <form action="/cart/remove/{{ $id }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">
                                            Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <h4 class="text-end text-success">
                Total: ₹{{ number_format($total, 2) }}
            </h4>

            <div class="text-end">
                <a href="/mobiles" class="btn btn-secondary">Continue Shopping</a>
                <a href="/checkout" class="btn btn-success">Checkout</a>
            </div>

        @else

            <div class="text-center p-4">
                <h4>Your Cart is Empty!</h4>
                <a href="/mobiles" class="btn btn-primary mt-2">Start Shopping</a>
            </div>

        @endif

    </div>
</div>

@endsection
