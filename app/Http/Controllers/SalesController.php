<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SalesController extends Controller
{
    public function createOrder()
    {
        return view('sales-create-order');
    }

    public function storeOrder(Request $request)
    {
        $lastOrder = Order::withTrashed()
            ->orderBy('id', 'desc')
            ->first();

        if (
            $lastOrder &&
            preg_match('/INV(\d+)/', $lastOrder->invoice, $matches)
        ) {

            $nextNumber = intval($matches[1]) + 1;

        } else {

            $nextNumber = 1;

        }

        $invoice = 'INV' . str_pad(
            $nextNumber,
            3,
            '0',
            STR_PAD_LEFT
        );

        Order::create([

            'user_id' => Auth::id(),

            'invoice' => $invoice,

            'customer_name' => $request->customer_name,

            'customer_number' => $request->customer_number,

            'fiscal_information' => $request->fiscal_information,

            'order_date' => Carbon::now(),

            'delivery_address' => $request->delivery_address,

            'notes' => $request->notes,

            'total' => $request->total,

            'status' => 'Ordered'

        ]);

        return redirect('/sales/manage-orders')
            ->with(
                'success',
                'Order created successfully.'
            );
    }

    public function manageOrders(Request $request)
    {
        $query = Order::query();

        if ($request->filled('invoice')) {

            $query->where(
                'invoice',
                'like',
                '%' . $request->invoice . '%'
            );

        }

        if ($request->filled('customer_number')) {

            $query->where(
                'customer_number',
                'like',
                '%' . $request->customer_number . '%'
            );

        }

        if ($request->filled('status')) {

            $query->where(
                'status',
                $request->status
            );

        }

        $orders = $query->latest()->get();

        return view(
            'sales-manage-orders',
            compact('orders')
        );
    }

    public function showOrder($id)
    {
        $order = Order::withTrashed()->findOrFail($id);

        return view(
            'sales-order-details',
            compact('order')
        );
    }

    public function editOrder($id)
    {
        $order = Order::withTrashed()->findOrFail($id);

        return view(
            'sales-edit-order',
            compact('order')
        );
    }

    public function deleteOrder($id)
    {
        $order = Order::findOrFail($id);

        $order->delete();

        return redirect('/sales/manage-orders')
            ->with('success', 'Order deleted successfully.');
    }

    public function deletedOrders(Request $request)
    {
        $query = Order::onlyTrashed();

        if ($request->filled('invoice')) {

            $query->where(
                'invoice',
                'like',
                '%' . $request->invoice . '%'
            );

        }

        if ($request->filled('customer_number')) {

            $query->where(
                'customer_number',
                'like',
                '%' . $request->customer_number . '%'
            );

        }

        $orders = $query->latest()->get();

        return view(
            'sales-deleted-orders',
            compact('orders')
        );
    }

    public function restoreOrder($id)
    {
        $order = Order::onlyTrashed()->findOrFail($id);

        $order->restore();

        return redirect('/sales/deleted-orders')
            ->with('success', 'Order restored successfully.');
    }

    public function updateOrder(Request $request, $id)
    {
        $order = Order::withTrashed()->findOrFail($id);

        $order->update([

            'notes' => $request->notes

        ]);

        return redirect('/sales/manage-orders')
            ->with('success', 'Order updated successfully.');
    }
}