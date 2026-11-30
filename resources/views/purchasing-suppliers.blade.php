@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header">

            Supplier Follow-Up

        </div>

        <div class="card-body">

            <a href="/home" class="btn btn-secondary mb-3">

                ← Back

            </a>

            <h4 class="mb-3">

                Order Status Overview

            </h4>

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>Invoice</th>

                        <th>Customer</th>

                        <th>Status</th>

                        <th>Order Date</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($orders as $order)

                    <tr>

                        <td>{{ $order->invoice }}</td>

                        <td>{{ $order->customer_name }}</td>

                        <td>{{ $order->status }}</td>

                        <td>{{ $order->order_date }}</td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="4" class="text-center">

                            No orders found.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

            <hr>

            <h4 class="mb-3">

                Purchase Requests Overview

            </h4>

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>Invoice</th>

                        <th>Material</th>

                        <th>Quantity</th>

                        <th>Unit</th>

                        <th>Requested At</th>

                        <th>Required Date</th>

                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($requests as $request)

                    <tr>

                        <td>{{ $request->order->invoice }}</td>

                        <td>{{ $request->material_name }}</td>

                        <td>{{ $request->quantity }}</td>

                        <td>{{ $request->unit }}</td>

                        <td>

                            {{ \Carbon\Carbon::parse($request->requested_at)->format('d/m/Y H:i') }}

                        </td>

                        <td>{{ $request->required_date }}</td>

                        <td>{{ $request->request_status }}</td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7" class="text-center">

                            No purchase requests found.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection