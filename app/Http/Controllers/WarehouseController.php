<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function prepare()
    {
        $orders = Order::latest()->get();

        return view(
            'warehouse-prepare',
            compact('orders')
        );
    }

    public function editStatus($id)
    {
        $order = Order::findOrFail($id);

        return view(
            'warehouse-edit-status',
            compact('order')
        );
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $order->update([

            'status' => $request->status

        ]);

        return redirect('/warehouse/prepare')
            ->with(
                'success',
                'Order status updated successfully.'
            );
    }

    public function packaging()
    {
        $orders = Order::latest()->get();

        return view(
            'warehouse-packaging',
            compact('orders')
        );
    }

    public function shipment()
    {
        $orders = Order::latest()->get();

        return view(
            'warehouse-shipment',
            compact('orders')
        );
    }
}