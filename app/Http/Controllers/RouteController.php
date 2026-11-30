<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function deliveries()
    {
        $orders = Order::latest()->get();

        return view('route-deliveries', compact('orders'));
    }

    public function completed()
    {
        $orders = Order::latest()->get();

        return view('route-completed', compact('orders'));
    }

    public function editStatus($id)
    {
        $order = Order::findOrFail($id);

        if ($order->status != 'In Process')
        {
            return redirect('/route/deliveries')
                ->with(
                    'success',
                    'Order must be In Process before moving to In Route.'
                );
        }

        return view(
            'route-edit-status',
            compact('order')
        );
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $order->update([
            'status' => 'In Route'
        ]);

        return redirect('/route/deliveries')
            ->with(
                'success',
                'Order moved to In Route.'
            );
    }

    public function markDelivered($id)
    {
        $order = Order::findOrFail($id);

        if ($order->status != 'In Route')
        {
            return redirect('/route/deliveries')
                ->with(
                    'success',
                    'Order must be In Route before marking it as Delivered.'
                );
        }

        $order->update([
            'status' => 'Delivered'
        ]);

        return redirect('/route/deliveries')
            ->with(
                'success',
                'Order delivered successfully.'
            );
    }
}