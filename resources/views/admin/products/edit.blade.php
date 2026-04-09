@extends('layouts.app')

@section('content')

<h3>Edit Product</h3>

<form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" value="{{ $product->name }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Price</label>
        <input type="text" name="price" value="{{ $product->price }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Image</label><br>
        <img src="{{ asset('images/'.$product->image) }}" width="80">
        <input type="file" name="image" class="form-control mt-2">
    </div>

    <button class="btn btn-primary">Update</button>
</form>

@endsection
