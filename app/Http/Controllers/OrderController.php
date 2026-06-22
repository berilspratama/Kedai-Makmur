<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Str;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $query = Order::query();

        if (request('search')) {
            $query->where('order_code', 'like', '%' . request('search') . '%');
        }

        if (request('status')) {
            $query->where('status', request('status'));
        } else {
            $query->whereIn('status', ['pending_payment', 'process']);
        }

        $data['type_menu'] = 'order';
        $data['orders'] = $query->latest()->get();

        return view('Page.Employee.Order.index', $data);
    }

    public function checkout()
    {
        return view('Page.Customer.checkout');
    }

    public function process(Request $request)
    {
        $request->validate([
            'order_type' => 'required',
            'table_id' => 'nullable'
        ]);

        $cart = session()->get('cart');

        if (!$cart) {
            return back()->with('error', 'Keranjang kosong!');
        }

        DB::beginTransaction();

        try {

            $total = 0;

            foreach ($cart as $id => $item) {
                $menu = Menu::lockForUpdate()->find($id);

                if ($menu->stock < $item['qty']) {
                    DB::rollBack();
                    return back()->with('error', 'Stok ' . $menu->name . ' tidak cukup!');
                }

                $total += $item['price'] * $item['qty'];
            }

            $orderCode = 'ORD-' . strtoupper(Str::random(6));

            $order = Order::create([
                'order_code' => $orderCode,
                'table_number' => $request->order_type == 'dinein' ? $request->table_number : null,
                'order_type' => $request->order_type,
                'queue_number' => rand(1, 999),
                'total_price' => $total,
                'status' => 'pending_payment',
                'paid_at' => null
            ]);

            foreach ($cart as $id => $item) {
                $menu = Menu::lockForUpdate()->find($id);

                $menu->stock -= $item['qty'];
                $menu->save();

                OrderDetail::create([
                    'order_id' => $order->id,
                    'menu_id' => $id,
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['qty'],
                    'notes' => null
                ]);
            }

            DB::commit();

            session()->forget('cart');

            return redirect("/waiting/{$orderCode}")
                ->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan!');
        }
    }

    public function waiting($orderCode)
    {
        $data['order'] = Order::where('order_code', $orderCode)->firstOrFail();
        return view('Page.Customer.waiting', $data);
    }

    public function accPay($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return back()->with('error', 'Pesanan tidak ditemukan!');
        }

        $order->update([
            'status' => 'process',
            'paid_at' => now()
        ]);

        return back()->with('success', 'Pembayaran berhasil diproses!');
    }

    public function done($id)
    {
        $order = Order::find($id);
        if (!$order) {
            return back()->with('error', 'Pesanan tidak ditemukan!');
        }

        $order->update([
            'status' => 'done'
        ]);

        return back()->with('success', 'Pesanan selesai!');
    }
}
