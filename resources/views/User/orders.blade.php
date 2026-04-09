{{-- USER --}}

@extends('layout')

@section('title', 'My Orders')

@section('content')
<div class="container mt-3">

    <h2>My Orders</h2>

    @if($orders->isEmpty())
        <div class="alert alert-info mt-3">You have no orders yet.</div>
        <a href="{{ route('events.index') }}" class="btn btn-primary">Browse Events</a>
    @else
        @php
            $groupedOrders = $orders->sortByDesc('created_at')->groupBy(function ($order) {
                return $order->created_at->format('F Y');
            });
        @endphp

        @foreach($groupedOrders as $month => $monthOrders)
            <h5 class="mt-4 text-muted">{{ $month }}</h5>
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Payment Method</th>
                            <th>Status</th>
                            <th class="text-end">Total (RM)</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($monthOrders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->created_at->format('d M Y') }}</td>
                                <td>{{ optional($order->payment)->payment_type ?? 'N/A' }}</td>
                                <td>
                                    @php $status = optional($order->payment)->status ?? 'pending'; @endphp
                                    <span class="badge bg-{{ $status === 'success' ? 'success' : ($status === 'failed' ? 'danger' : 'secondary') }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>
                                <td class="text-end">{{ number_format($order->total_amount, 2) }}</td>
                                <td class="text-end">
                                    <a href="{{ route('order.details', $order->id) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-info-circle"></i> Details
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    @endif

    <div class="mt-3">
        <a href="{{ route('profile') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Profile
        </a>
    </div>

</div>
@endsection
