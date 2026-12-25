@extends('layouts.app')
@section('title', 'Edit Order')
@section('subtitle', $order->order_number)

@section('content')
<form method="POST" action="{{ route('orders.update', $order) }}" class="panel">
    @csrf
    @method('PUT')
    @include('orders._form')
    <button class="btn btn-dark">Update Order</button>
    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-dark">Cancel</a>
</form>
@endsection
