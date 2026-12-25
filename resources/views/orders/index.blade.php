@extends('layouts.app')
@section('title', 'Orders')
@section('subtitle', $orders->total() . ' order(s) found')

@section('content')
<form method="GET" action="{{ route('orders.index') }}" class="panel mb-3">
    <div class="row g-2">
        <div class="col-lg-4">
            <label class="form-label small">Search</label>
            <input type="text" name="search" class="form-control" placeholder="Order no, customer, table or item" value="{{ $filters['search'] ?? '' }}">
        </div>
        <div class="col-lg-2">
            <label class="form-label small">From date</label>
            <input type="date" name="from" class="form-control" value="{{ $filters['from'] ?? '' }}">
        </div>
        <div class="col-lg-2">
            <label class="form-label small">To date</label>
            <input type="date" name="to" class="form-control" value="{{ $filters['to'] ?? '' }}">
        </div>
        <div class="col-lg-2">
            <label class="form-label small">Status</label>
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach (\App\Models\Order::STATUSES as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-2 d-flex gap-2 align-items-end">
            <button class="btn btn-dark flex-fill">Search</button>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-dark">Reset</a>
        </div>
    </div>
</form>

<div class="panel table-responsive">
    <table class="table align-middle mb-0">
        <thead>
            <tr><th>Order No</th><th>Customer / Table</th><th>Items</th><th>Date &amp; Time</th><th>Total</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td class="text-nowrap">{{ $order->order_number }}</td>
                    <td>{{ $order->customer_ref }}</td>
                    <td>
                        @foreach ($order->items as $item)
                            <div>{{ $item->quantity }} × {{ $item->item_name }}</div>
                        @endforeach
                    </td>
                    <td class="text-nowrap">{{ $order->ordered_at->format('d M Y') }}<br><small class="text-muted">{{ $order->ordered_at->format('h:i A') }}</small></td>
                    <td class="text-nowrap">₹{{ number_format($order->total_amount, 2) }}</td>
                    <td><span class="status status-{{ $order->status }}">{{ $order->status }}</span></td>
                    <td class="text-nowrap">
                        @if ($order->nextStatuses())
                            <div class="mb-1">@include('orders._actions')</div>
                        @endif
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-dark">View</a>
                        <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                        <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this order?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No orders found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $orders->links() }}</div>
@endsection
