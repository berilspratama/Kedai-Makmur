<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\OrderDetail;
use App\Models\Order;
use App\Models\Menu;
use Carbon\Carbon;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function dashboard()
    {
        $data['type_menu'] = 'dashboard';

        $filter = request('filter', 'today');
        $data['filter'] = $filter;

        $query = Order::whereIn('status', ['process', 'done']);

        if ($filter == 'today') {
            $query->whereDate('created_at', Carbon::today());
        } elseif ($filter == 'week') {
            $query->whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ]);
        } elseif ($filter == 'month') {
            $query->whereMonth('created_at', Carbon::now()->month)
                  ->whereYear('created_at', Carbon::now()->year);
        }

        $data['total_orders'] = (clone $query)->count();
        $data['total_revenue'] = (clone $query)->sum('total_price');

        $data['best_selling_owner'] = OrderDetail::selectRaw('menu_id, SUM(qty) as total_qty')
            ->whereHas('order', function ($q) use ($filter) {

                $q->whereIn('status', ['process', 'done']);

                if ($filter == 'today') {
                    $q->whereDate('created_at', Carbon::today());
                } elseif ($filter == 'week') {
                    $q->whereBetween('created_at', [
                        Carbon::now()->startOfWeek(),
                        Carbon::now()->endOfWeek()
                    ]);
                } elseif ($filter == 'month') {
                    $q->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
                }

            })
            ->groupBy('menu_id')
            ->with('menu')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        $data['pending'] = Order::where('status', 'pending_payment')->count();
        $data['process'] = Order::where('status', 'process')->count();
        $data['done'] = Order::where('status', 'done')->count();
        $data['expired'] = Order::where('status', 'expired')->count();

        $today = Carbon::today();

        $data['today_orders'] = Order::whereDate('created_at', $today)->count();

        $data['today_revenue'] = Order::whereDate('created_at', $today)
            ->whereIn('status', ['process', 'done'])
            ->sum('total_price');

        $data['low_stock'] = Menu::where('stock', '<=', 3)->get();

        $data['recent_orders'] = Order::latest()->take(5)->get();

        return view('Page.Employee.dashboard', $data);
    }

    public function showLoginForm()
    {
        return view('Page.auth.login');
    }

    public function login()
    {
        $credentials = request()->validate([
            'name' => 'required',
            'password' => ['required'],
        ]);

        if (auth()->attempt($credentials)) {
            request()->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'name' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout()
    {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login');
    }
}