<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Menu;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ExpireOrder extends Command
{
    protected $signature = 'order:expire';
    protected $description = 'Auto cancel order yang belum dibayar';

    public function handle()
    {
        $expiredOrders = Order::where('status', 'pending_payment')
            ->where('created_at', '<=', Carbon::now()->subMinutes(1))
            ->get();

        foreach ($expiredOrders as $order) {

            DB::beginTransaction();

            try {

                $details = OrderDetail::where('order_id', $order->id)->get();

                foreach ($details as $item) {
                    $menu = Menu::find($item->menu_id);

                    $menu->stock += $item->qty;
                    $menu->save();
                }

                $order->update([
                    'status' => 'expired'
                ]);

                DB::commit();

            } catch (\Exception $e) {
                DB::rollBack();
            }
        }

        return Command::SUCCESS;
    }
}