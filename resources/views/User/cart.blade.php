{{-- USER --}}

@extends('layout')

@section('title', 'My Cart')

@section('content')
<div class="container mt-3">

    <h2>My Cart</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($carts->isEmpty())
        <div class="alert alert-info mt-3">Your cart is empty.</div>
        <a href="{{ route('events.index') }}" class="btn btn-primary">Browse Events</a>
    @else
        <div class="table-responsive mt-3">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Session</th>
                        <th>Seats</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($carts as $cart)
                        <tr>
                            <td>{{ $cart->eventSession->event->name ?? 'N/A' }}</td>
                            <td>
                                {{ $cart->eventSession->start_time->format('d M Y, g:ia') }}
                                &ndash;
                                {{ $cart->eventSession->end_time->format('g:ia') }}
                            </td>
                            <td>
                                @if($cart->seat_ids)
                                    {{ implode(', ', $cart->seat_ids) }}
                                    <span class="text-muted">({{ count($cart->seat_ids) }} seat{{ count($cart->seat_ids) > 1 ? 's' : '' }})</span>
                                @else
                                    &mdash;
                                @endif
                            </td>
                            <td>RM {{ number_format($cart->total_amount, 2) }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $cart->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm remove-cart-btn">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end fw-bold">Grand Total</td>
                        <td class="fw-bold">RM {{ number_format($carts->sum('total_amount'), 2) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-3">
            <form action="{{ route('cart.confirm') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success btn-confirm-cart">
                    <i class="fas fa-credit-card"></i> Proceed to Payment
                </button>
            </form>
        </div>
    @endif

</div>
@endsection
