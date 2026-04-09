@extends('layouts.app')

@section('content')

<h3>Orders</h3>

<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Restaurant</th>
            <th>Total Price</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->user->name ?? 'N/A' }}</td>
            <td>{{ $order->restaurant->name ?? 'N/A' }}</td>
            <td>{{ $order->total_price }}</td>
            <td>
                <span class="badge bg-info">{{ $order->status }}</span>
            </td>
            <td>
                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-primary btn-sm">View</a>
                <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-warning btn-sm">Update</a>
                <a href="{{ route('orders.delete', $order->id) }}" class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
