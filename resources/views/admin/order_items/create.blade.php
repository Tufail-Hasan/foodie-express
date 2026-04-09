@extends('layouts.app')

@section('content')

<h3>Add Order Item</h3>

<form action="{{ route('admin.order_items.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Order</label>
        <select name="order_id" class="form-control">
            <option value="">-- Select Order --</option>
            @foreach($orders as $order)
                <option value="{{ $order->id }}">Order #{{ $order->id }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Food</label>
        <select name="food_id" class="form-control">
            <option value="">-- Select Food --</option>
            @foreach($products as $product)
                <option value="{{ $product->id }}">
                    {{ $product->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Quantity</label>
        <input type="number" name="quantity" class="form-control" min="1" value="1">
    </div>

    <button class="btn btn-success">Save</button>
</form>

@endsection
