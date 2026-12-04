<?php

namespace App\Http\Controllers;

use App\Models\Mobile;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart', compact('cart', 'total'));
    }

    public function add($id)
    {
        $mobile = Mobile::findOrFail($id);

        if ($mobile->quantity < 1) {
            return back()->with('error', 'Mobile is out of stock');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($cart[$id]['quantity'] >= $mobile->quantity) {
                return back()->with('error', 'Available stock limit reached');
            }

            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'name' => $mobile->mobile_name,
                'price' => $mobile->price,
                'quantity' => 1,
                'stock' => $mobile->quantity
            ];
        }

        session()->put('cart', $cart);

        return redirect('/cart')->with('success', 'Mobile added to cart');
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return redirect('/cart');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $mobile = Mobile::findOrFail($id);

        if ($request->quantity > $mobile->quantity) {
            return back()->with('error', 'Not enough stock available');
        }

        $cart[$id]['quantity'] = $request->quantity;
        session()->put('cart', $cart);

        return redirect('/cart')->with('success', 'Quantity updated');
    }


    public function remove($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return redirect('/cart')->with('success', 'Item removed');
    }
}
