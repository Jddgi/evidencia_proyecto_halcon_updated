@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header">

            Move Order To In Route

        </div>

        <div class="card-body">

            <a
                href="/route/deliveries"
                class="btn btn-secondary mb-3"
            >
                ← Back
            </a>

            <div class="alert alert-info">

                Invoice:
                <strong>{{ $order->invoice }}</strong>

            </div>

            <form
                method="POST"
                action="/route/order/{{ $order->id }}/update-status"
            >

                @csrf

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Confirm In Route
                </button>

            </form>

        </div>

    </div>

</div>

@endsection