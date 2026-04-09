{{-- USER --}}

@extends('layout')

@section('title', 'Order Details')

@section('content')
<div class="container mt-3">

    <h2>Order Details</h2>

    <div class="order-details-container mt-3">

        <div class="order-payment-details">
            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
            <p><strong>Order Date:</strong> {{ $order->created_at->format('d M Y') }}</p>
            <p><strong>Payment ID:</strong> #{{ optional($order->payment)->id ?? 'N/A' }}</p>
            <p><strong>Payment Status:</strong> {{ optional($order->payment)->status ?? 'Not Available' }}</p>
            <p><strong>Payment Method:</strong> {{ optional($order->payment)->payment_type ?? 'Not Available' }}</p>
        </div>

        @if($order->carts && $order->carts->count())
            @php $seatCounter = 1; @endphp
            <div class="table-responsive mt-3">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Event</th>
                            <th>Session</th>
                            <th>Seat</th>
                            <th>Section</th>
                            <th class="text-end">Price (RM)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->carts as $cart)
                            @php $seats = $cart->getSeats(); @endphp
                            @foreach($seats as $seat)
                                <tr>
                                    <td>{{ $seatCounter++ }}</td>
                                    <td>{{ optional($cart->eventSession)->event->name ?? 'N/A' }}</td>
                                    <td>
                                        {{ optional($cart->eventSession)->start_time->format('d M Y') ?? 'N/A' }},
                                        {{ optional($cart->eventSession)->start_time->format('g:ia') ?? 'N/A' }}
                                        &ndash;
                                        {{ optional($cart->eventSession)->end_time->format('g:ia') ?? 'N/A' }}
                                    </td>
                                    <td>Row {{ $seat->row }}, No. {{ $seat->number }}</td>
                                    <td>{{ ucfirst($seat->section) }}</td>
                                    <td class="text-end">{{ number_format($seat->price, 2) }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-end fw-bold">Total</td>
                            <td class="text-end fw-bold">RM {{ number_format($order->total_amount, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <p>No items found for this order.</p>
        @endif

    </div>

    <div class="mt-3">
        <a href="{{ route('profile.orders') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to My Orders
        </a>
    </div>

</div>
@endsection
