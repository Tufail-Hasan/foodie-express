@extends('layouts.app')

@section('content')

<h3>Add Product</h3>

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <select name="restaurant_id" class="form-control" required>
    <option value="">Select Restaurant</option>
    @foreach($restaurants as $restaurant)
        <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
    @endforeach
    </select>

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control">
    </div>

    <div class="mb-3">
        <label>Price</label>
        <input type="text" name="price" class="form-control">
    </div>

    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button class="btn btn-success">Save</button>
</form>

@endsection
