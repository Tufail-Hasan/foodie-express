@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between">
    <h3>Order Items</h3>
    <a href="{{ route('order_items.create') }}" class="btn btn-primary">Add Item</a>
</div>

<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>Order</th>
            <th>Food</th>
            <th>Quantity</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($items as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>#{{ $item->order->id }}</td>
            <td>{{ $item->food->name }}</td>
            <td>{{ $item->quantity }}</td>
            <td>
                <a href="{{ route('order_items.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="{{ route('order_items.delete', $item->id) }}" class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
