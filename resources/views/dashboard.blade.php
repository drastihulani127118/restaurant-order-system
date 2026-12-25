@extends('layouts.app')
@section('title', 'Dashboard')
@section('subtitle', now()->format('l, d F Y'))

@section('content')
<div class="row g-3 mb-4">
    @foreach ([
        ["Today's orders", $todayOrders, route('orders.index', ['from' => today()->toDateString(), 'to' => today()->toDateString()])],
        ["Today's sales", '₹' . number_format($todaySales, 2), null],
        ['Placed', $counts['placed'] ?? 0, route('orders.index', ['status' => 'placed'])],
        ['Preparing', $counts['preparing'] ?? 0, route('orders.index', ['status' => 'preparing'])],
        ['Served', $counts['served'] ?? 0, route('orders.index', ['status' => 'served'])],
        ['Cancelled', $counts['cancelled'] ?? 0, route('orders.index', ['status' => 'cancelled'])],
    ] as [$label, $value, $link])
        <div class="col-6 col-md-4">
            <a @if ($link) href="{{ $link }}" @endif class="panel stat">
                <span class="stat-label">{{ $label }}</span>
                <span class="stat-value">{{ $value }}</span>
            </a>
        </div>
    @endforeach
</div>

<h2 class="h5 mb-3">Kitchen queue</h2>
<div class="row g-3">
    @forelse ($pending as $order)
        <div class="col-md-6 col-xl-4">
            <div class="panel h-100 d-flex flex-column">
                <div class="d-flex justify-content-between mb-2">
                    <a href="{{ route('orders.show', $order) }}" class="fw-bold text-dark">{{ $order->order_number }}</a>
                    <span class="status status-{{ $order->status }}">{{ $order->status }}</span>
                </div>
                <div class="text-muted small mb-2">{{ $order->customer_ref }} · {{ $order->ordered_at->format('d M, h:i A') }}</div>
                <ul class="list-unstyled flex-grow-1">
                    @foreach ($order->items as $item)
                        <li>{{ $item->quantity }} × {{ $item->item_name }}</li>
                    @endforeach
                </ul>
                <div>@include('orders._actions')</div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="panel text-center text-muted">No pending orders.</div></div>
    @endforelse
</div>
@endsection
