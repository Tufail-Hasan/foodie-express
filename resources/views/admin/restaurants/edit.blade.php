@extends('layouts.app')

@section('content')

<h3>Edit Restaurant</h3>

<form action="{{ route('restaurants.update', $restaurant->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" value="{{ $restaurant->name }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Address</label>
        <textarea name="address" class="form-control">{{ $restaurant->address }}</textarea>
    </div>

    <div class="mb-3">
        <label>Image</label><br>
        <img src="{{ asset('images/'.$restaurant->image) }}" width="80">
        <input type="file" name="image" class="form-control mt-2">
    </div>

    <button class="btn btn-primary">Update</button>
</form>

@endsection
