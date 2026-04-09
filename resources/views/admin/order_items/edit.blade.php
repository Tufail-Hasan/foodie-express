@extends('layouts.app')

@section('content')

<h3>Edit Order Item</h3>

<form action="{{ route('order_items.update', $item->id) }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Order</label>
        <select name="order_id" class="form-control">
            @foreach($orders as $order)
                <option value="{{ $order->id }}" {{ $item->order_id == $order->id ? 'selected' : '' }}>
                    Order #{{ $order->id }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Food</label>
        <select name="food_id" class="form-control">
            @foreach($foods as $food)
                <option value="{{ $food->id }}" {{ $item->food_id == $food->id ? 'selected' : '' }}>
                    {{ $food->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Quantity</label>
        <input type="number" name="quantity" value="{{ $item->quantity }}" class="form-control">
    </div>

    <button class="btn btn-primary">Update</button>
</form>

@endsection
