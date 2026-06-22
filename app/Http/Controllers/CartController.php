<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $data['cart'] = session()->get('cart', []);
        return view('Page.Customer.cart', $data);
    }

    public function add($id, Request $request)
    {
        $menu = Menu::findOrFail($id);

        $cart = session()->get('cart', []);

        $qty = $request->qty ?? 1;

        if ($qty > $menu->stock) {
            // dd("error");
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $qty;
        } else {
            $cart[$id] = [
                'name' => $menu->name,
                'price' => $menu->price,
                'qty' => $qty,
                'img' => $menu->image,
                'notes' => $request->notes
            ];
        }

        session()->put('cart', $cart);

        return back();
    }

    public function remove($id)
    {
        $data['cart'] = session()->get('cart');

        if (isset($data['cart'][$id])) {
            unset($data['cart'][$id]);
            session()->put('cart', $data['cart']);
        }

        return back();
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart');

        if (isset($cart[$id])) {
            $cart[$id]['qty'] = $request->qty;
            session()->put('cart', $cart);
        }

        return back();
    }
}
