@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header">

            Create Material Request

        </div>

        <div class="card-body">

            <a href="/purchasing/requests"
               class="btn btn-secondary mb-3">

                ← Back

            </a>

            <div class="alert alert-info">

                Invoice:
                <strong>{{ $order->invoice }}</strong>

            </div>

            <form
                method="POST"
                action="/purchasing/request/{{ $order->id }}/store"
            >

                @csrf

                <div class="mb-3">

                    <label>Material Name</label>

                    <input
                        type="text"
                        name="material_name"
                        class="form-control"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label>Quantity</label>

                    <input
                        type="number"
                        step="0.01"
                        name="quantity"
                        class="form-control"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label>Unit</label>

                    <select
                        name="unit"
                        class="form-control"
                    >

                        <option value="kg">kg</option>

                        <option value="ml">ml</option>

                        <option value="units">units</option>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Required Date</label>

                    <input
                        type="date"
                        name="required_date"
                        class="form-control"
                        required
                    >

                </div>

                <button
                    type="submit"
                    class="btn btn-success"
                >
                    Save Request
                </button>

            </form>

        </div>

    </div>

</div>

@endsection