@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header">

            Change Order Status

        </div>

        <div class="card-body">

            <a
                href="/warehouse/prepare"
                class="btn btn-secondary mb-3"
            >
                ← Back
            </a>

            <div class="alert alert-info">

                Invoice:

                <strong>

                    {{ $order->invoice }}

                </strong>

            </div>

            <form
                method="POST"
                action="/warehouse/order/{{ $order->id }}/update-status"
            >

                @csrf

                <div class="mb-3">

                    <label>Status</label>

                    <select
                        name="status"
                        class="form-control"
                    >

                        <option
                            value="Ordered"
                            {{ $order->status == 'Ordered' ? 'selected' : '' }}
                        >
                            Ordered
                        </option>

                        <option
                            value="In Process"
                            {{ $order->status == 'In Process' ? 'selected' : '' }}
                        >
                            In Process
                        </option>

                    </select>

                </div>

                <button
                    type="submit"
                    class="btn btn-success"
                >
                    Save Changes
                </button>

            </form>

        </div>

    </div>

</div>

@endsection