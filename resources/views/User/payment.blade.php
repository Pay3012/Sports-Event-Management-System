{{-- USER --}}

@extends('layout')

@section('title', 'Payment')

@section('content')
<div class="container mt-3">

    <h2>Payment</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row mt-4">

        {{-- Order Summary --}}
        <div class="col-md-7 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    @if(session('cartItems'))
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Event</th>
                                        <th>Session</th>
                                        <th>Seats</th>
                                        <th class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(session('cartItems') as $item)
                                        <tr>
                                            <td>{{ $item['event_name'] }}</td>
                                            <td>{{ $item['session_time'] }}</td>
                                            <td>
                                                @if(is_array($item['seat_ids']))
                                                    {{ implode(', ', $item['seat_ids']) }}
                                                @else
                                                    {{ $item['seat_ids'] }}
                                                @endif
                                            </td>
                                            <td class="text-end">RM {{ number_format($item['total_amount'], 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">Total</td>
                                        <td class="text-end fw-bold">RM {{ number_format($order->total_amount, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <p class="mb-0"><strong>Total Amount:</strong> RM {{ number_format($order->total_amount, 2) }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Payment Form --}}
        <div class="col-md-5 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Select Payment Method</h5>
                </div>
                <div class="card-body">
                    <form id="payment-form" action="{{ route('payment.process') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="credit_card" value="credit_card" checked>
                                <label class="form-check-label" for="credit_card">
                                    <i class="fas fa-credit-card me-1"></i> Credit Card
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal">
                                <label class="form-check-label" for="paypal">
                                    <i class="fab fa-paypal me-1"></i> PayPal
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="cash_on_delivery" value="cash_on_delivery">
                                <label class="form-check-label" for="cash_on_delivery">
                                    <i class="fas fa-money-bill-wave me-1"></i> Cash on Delivery
                                </label>
                            </div>
                            @error('payment_method')
                                <div class="text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Total: RM {{ number_format($order->total_amount, 2) }}</span>
                            <button type="button" id="pay-now-btn" class="btn btn-success">
                                <i class="fas fa-lock me-1"></i> Pay Now
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <div class="mt-3">
                <a href="{{ route('cart') }}" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-arrow-left me-1"></i> Back to Cart
                </a>
            </div>
        </div>

    </div>

</div>
@endsection
