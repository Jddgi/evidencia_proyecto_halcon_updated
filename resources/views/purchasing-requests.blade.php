@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header">

            Purchase Requests

        </div>

        <div class="card-body">

            <a href="/home"
               class="btn btn-secondary mb-3">

                ← Back

            </a>

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            <h5 class="mb-3">

                Available Orders

            </h5>

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>Invoice</th>

                        <th>Customer</th>

                        <th>Status</th>

                        <th>Order Date</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($orders as $order)

                    <tr>

                        <td>{{ $order->invoice }}</td>

                        <td>{{ $order->customer_name }}</td>

                        <td>{{ $order->status }}</td>

                        <td>{{ $order->order_date }}</td>

                        <td>

                            <a
                                href="/purchasing/request/{{ $order->id }}"
                                class="btn btn-primary btn-sm"
                            >
                                Create Request
                            </a>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

            <hr>

            <h5 class="mb-3">

                Created Material Requests

            </h5>

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>Invoice</th>

                        <th>Material</th>

                        <th>Quantity</th>

                        <th>Unit</th>

                        <th>Required Date</th>

                        <th>Status</th>

                        <th>Requested At</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($requests as $request)

                    <tr>

                        <td>{{ $request->order->invoice }}</td>

                        <td>{{ $request->material_name }}</td>

                        <td>{{ $request->quantity }}</td>

                        <td>{{ $request->unit }}</td>

                        <td>{{ $request->required_date }}</td>

                        <td>{{ $request->request_status }}</td>

                        <td>{{ $request->requested_at }}</td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7" class="text-center">

                            No requests have been created yet.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection