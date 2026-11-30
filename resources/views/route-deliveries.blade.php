@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header">

            Assigned Deliveries

        </div>

        <div class="card-body">

            <a href="/home" class="btn btn-secondary mb-3">

                ← Back

            </a>

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>Invoice</th>

                        <th>Customer</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($orders as $order)

                    <tr>

                        <td>{{ $order->invoice }}</td>

                        <td>{{ $order->customer_name }}</td>

                        <td>{{ $order->status }}</td>

                        <td>

                            @if($order->status == 'In Process')

                                <form
                                    method="POST"
                                    action="/route/order/{{ $order->id }}/update-status"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="btn btn-primary btn-sm"
                                    >
                                        Move To In Route
                                    </button>

                                </form>

                            @elseif($order->status == 'In Route')

                                <form
                                    method="POST"
                                    action="/route/order/{{ $order->id }}/delivered"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="btn btn-success btn-sm"
                                    >
                                        Mark Delivered
                                    </button>

                                </form>

                            @elseif($order->status == 'Delivered')

                                <span class="badge bg-success">

                                    Delivered

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    Must be In Process

                                </span>

                            @endif

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection