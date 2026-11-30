<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\PurchaseRequest;
use Carbon\Carbon;

class PurchasingController extends Controller
{
    public function materials()
    {
        $orders = Order::latest()->get();

        return view(
            'purchasing-materials',
            compact('orders')
        );
    }

    public function requests()
    {
        $orders = Order::latest()->get();

        $requests = PurchaseRequest::with('order')
            ->latest()
            ->get();

        return view(
            'purchasing-requests',
            compact(
                'orders',
                'requests'
            )
        );
    }

    public function suppliers()
{
    $orders = Order::latest()->get();

    $requests = PurchaseRequest::with('order')
        ->latest()
        ->get();

    return view(
        'purchasing-suppliers',
        compact(
            'orders',
            'requests'
        )
    );
}

    public function createRequest($id)
    {
        $order = Order::findOrFail($id);

        return view(
            'purchasing-create-request',
            compact('order')
        );
    }

    public function storeRequest(Request $request, $id)
    {
        PurchaseRequest::create([

            'order_id' => $id,

            'material_name' => $request->material_name,

            'quantity' => $request->quantity,

            'unit' => $request->unit,

            'required_date' => $request->required_date,

            'request_status' => 'Requested',

            'requested_at' => Carbon::now()

        ]);

        return redirect('/purchasing/requests')
            ->with(
                'success',
                'Purchase request created successfully.'
            );
    }

    public function editStatus($id)
    {
        $order = Order::findOrFail($id);

        return view(
            'purchasing-edit-status',
            compact('order')
        );
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $order->update([

            'status' => $request->status

        ]);

        return redirect('/purchasing/materials')
            ->with(
                'success',
                'Order status updated successfully.'
            );
    }
}