<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        $data['type_menu'] = 'report';
        $start = request('start_date');
        $end   = request('end_date');

        $query = Order::where('status', '!=', 'pending_payment');

        if ($start && $end) {
            $query->whereBetween('created_at', [$start, $end]);
        }

        $data['total'] = $query->sum('total_price');

        $data['today'] = Order::whereDate('created_at', Carbon::today())
            ->where('status', '!=', 'pending_payment')
            ->sum('total_price');

        $data['week'] = Order::whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])
            ->where('status', '!=', 'pending_payment')
            ->sum('total_price');

        $data['month'] = Order::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->where('status', '!=', 'pending_payment')
            ->sum('total_price');

        $data['orders'] = $query->latest()->get();

        if (request('search')) {
            $query->where(function ($q) {
                $q->where('order_code', 'like', '%' . request('search') . '%');
            });
        }

        return view('Page.Employee.report.index', $data);
    }
}
