<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Customer;
use App\Models\Mobile;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        if (empty(session('cart'))) {
            return redirect('/cart')->with('error', 'Your cart is empty');
        }

        $cart = session('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('checkout', compact('cart', 'total'));
    }
    public function placeOrder(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required'
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Your cart is empty');
        }

        $order = DB::transaction(function () use ($request, $cart) {
            $total = 0;

            foreach ($cart as $id => $item) {
                $mobile = Mobile::where('id', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($item['quantity'] > $mobile->quantity) {
                    throw new \RuntimeException(
                        $mobile->mobile_name . ' has insufficient stock'
                    );
                }

                $total += $mobile->price * $item['quantity'];
            }
            $customer = Customer::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address
            ]);

            $order = Order::create([
                'customer_id' => $customer->id,
                'total_amount' => $total,
                'order_date' => now(),
                'status' => 'Placed'
            ]);

            foreach ($cart as $id => $item) {
                $mobile = Mobile::findOrFail($id);

                Cart::create([
                    'customer_id' => $customer->id,
                    'mobile_id' => $mobile->id,
                    'quantity' => $item['quantity'],
                    'order_id' => $order->id
                ]);

                $mobile->decrement('quantity', $item['quantity']);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect('/bill/' . $order->id)->with(
            'success',
            'Bill generated and order placed successfully'
        );
    }

    public function bill($id)
    {
        $order = Order::with(['customer', 'items.mobile'])->findOrFail($id);
        return view('bill', compact('order'));
    }

    public function index()
    {
        $orders = Order::with(['customer', 'items.mobile'])
            ->latest()
            ->get();

        return view('orders', compact('orders'));
    }
}
