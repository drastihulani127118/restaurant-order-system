@extends('layouts.app')
@section('title', 'New Order')

@section('content')
<form method="POST" action="{{ route('orders.store') }}" class="panel">
    @csrf
    @include('orders._form')
    <button class="btn btn-dark">Save Order</button>
    <a href="{{ route('orders.index') }}" class="btn btn-outline-dark">Cancel</a>
</form>
@endsection
