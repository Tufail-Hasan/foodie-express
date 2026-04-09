@extends('layouts.app')

@section('content')

<h3>Update Order Status</h3>

<form action="{{ route('orders.update', $order->id) }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="cooking" {{ $order->status == 'cooking' ? 'selected' : '' }}>Cooking</option>
            <option value="delivering" {{ $order->status == 'delivering' ? 'selected' : '' }}>Delivering</option>
            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>
    </div>

    <button class="btn btn-success">Update</button>
</form>

@endsection
