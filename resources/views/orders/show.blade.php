@extends('layouts.app')
@section('title', $order->order_number)
@section('subtitle', 'Order details and bill')

@section('content')
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Bill: {{ $order->order_number }}</h2>
        <span class="status status-{{ $order->status }}">{{ $order->status }}</span>
    </div>
    <p class="mb-1"><strong>Customer / Table:</strong> {{ $order->customer_ref }}</p>
    <p><strong>Date &amp; Time:</strong> {{ $order->ordered_at->format('d M Y, h:i A') }}</p>

    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th class="text-end">Amount</th></tr></thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->item_name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>₹{{ number_format($item->price, 2) }}</td>
                        <td class="text-end">₹{{ number_format($item->quantity * $item->price, 2) }}</td>
                    </tr>
                @endforeach
                <tr><th colspan="3">Total</th><th class="text-end">₹{{ number_format($order->total_amount, 2) }}</th></tr>
            </tbody>
        </table>
    </div>

    <div class="no-print d-flex flex-wrap gap-2">
        @include('orders._actions')
        <button type="button" class="btn btn-sm btn-outline-dark" onclick="window.print()">Print bill</button>
    <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-outline-dark">Edit</a>
    <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this order?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-sm btn-outline-danger">Delete</button>
    </form>
    <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-dark">Back</a>
    </div>
</div>
@endsection
