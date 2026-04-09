{{-- USER --}}

@extends('layout')

@section('title', 'Select Seat')

@section('content')
<div class="container mt-3">

    <h2>{{ $session->event->name }}</h2>
    <p class="text-muted">
        Session {{ $session->id }} &mdash;
        {{ $session->start_time->format('l, j F Y') }},
        {{ $session->start_time->format('g:ia') }} &ndash; {{ $session->end_time->format('g:ia') }}
    </p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="seat-map-legend mt-4">
        <div class="legend-item"><span class="legend-color available"></span> Available</div>
        <div class="legend-item"><span class="legend-color unavailable"></span> Booked</div>
        <div class="legend-item"><span class="legend-color selected-cart"></span> In Your Cart</div>
        <div class="legend-item"><span class="legend-color selected"></span> Selected</div>
    </div>

    <div class="seat-map">

        <div class="seat-section upper">
            @foreach(['upper'] as $section)
                <div class="seat-section {{ $section }}">
                    @foreach(array_reverse($seatMap[$section]) as $row => $seats)
                        <div class="row-container">
                            <span class="row-label">{{ $row }}</span>
                            <div class="row">
                                @foreach($seats as $seat)
                                    <button type="button"
                                        class="seat {{ $seat->is_booked ? 'unavailable' : ($seat->is_in_cart ? 'selected-cart' : 'available') }}"
                                        data-seat-id="{{ $seat->id }}"
                                        {{ $seat->is_booked ? 'disabled' : '' }}
                                        {{ $seat->is_in_cart ? 'disabled' : '' }}>
                                        {{ $seat->label }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <div class="{{ $stadiumClass }}">
            <span class="stadium-label">{{ $stadiumLabel }}</span>
        </div>

        <div class="seat-section lower">
            @foreach(['lower'] as $section)
                <div class="seat-section {{ $section }}">
                    @foreach($seatMap[$section] as $row => $seats)
                        <div class="row-container">
                            <span class="row-label">{{ $row }}</span>
                            <div class="row">
                                @foreach($seats as $seat)
                                    <button type="button"
                                        class="seat {{ $seat->is_booked ? 'unavailable' : ($seat->is_in_cart ? 'selected-cart' : 'available') }}"
                                        data-seat-id="{{ $seat->id }}"
                                        {{ $seat->is_booked ? 'disabled' : '' }}
                                        {{ $seat->is_in_cart ? 'disabled' : '' }}>
                                        {{ $seat->label }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

    </div>

    {{-- Cart Form --}}
    <div class="mt-4">
        <form id="seat-selection-form" action="{{ route('session.confirm-seat', $session->id) }}" method="POST">
            @csrf
            <input type="hidden" name="selected_seat_id" id="selected_seat_id" value="">

            <div class="d-flex align-items-center gap-3 flex-wrap">
                <p class="mb-0">
                    <strong>Price per seat:</strong> RM {{ number_format($session->event->price_per_seat, 2) }}
                </p>
                <p class="mb-0">
                    <strong>Total:</strong> RM <span id="total_price">0.00</span>
                </p>
                <button type="submit" class="btn btn-primary">Add to Cart</button>
                <a href="{{ route('cart') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-shopping-cart"></i> View Cart
                </a>
            </div>
        </form>
    </div>

</div>
@endsection

@section('scripts')
<script>
    var selectSeat = {
        pricePerSeat: {{ $session->event->price_per_seat }}
    };
</script>
@endsection
