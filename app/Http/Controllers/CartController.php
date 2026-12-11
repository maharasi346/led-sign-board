<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = collect($cart)->sum('price');

        return view('pages.cart', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'sign_text' => 'required|string|max:60',
            'font'      => 'required|string',
            'color'     => 'required|string',
            'size'      => 'required|string',
            'price'     => 'required|numeric|min:0',
        ]);

        $cart = session('cart', []);
        $cart[] = [
            'id'        => uniqid(),
            'sign_text' => $request->sign_text,
            'font'      => $request->font,
            'color'     => $request->color,
            'size'      => $request->size,
            'price'     => $request->price,
        ];
        session(['cart' => $cart]);

        return redirect()->route('cart')->with('success', 'Sign added to cart!');
    }

    public function remove(string $id)
    {
        $cart = collect(session('cart', []))->reject(fn($item) => $item['id'] === $id)->values()->all();
        session(['cart' => $cart]);

        return redirect()->route('cart')->with('success', 'Item removed.');
    }

    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart');
    }
}
