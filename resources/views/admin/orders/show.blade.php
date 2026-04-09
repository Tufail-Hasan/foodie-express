@extends('layouts.app')

@section('content')

<h3>Order Details</h3>

<div class="card p-3">
    <p><strong>User:</strong> {{ $order->user->name }}</p>
    <p><strong>Restaurant:</strong> {{ $order->restaurant->name }}</p>
    <p><strong>Total Price:</strong> {{ $order->total_price }}</p>
    <p><strong>Status:</strong> {{ $order->status }}</p>
</div>

@endsection
