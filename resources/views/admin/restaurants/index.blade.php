@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between">
    <h3>Restaurants</h3>
    <a href="{{ route('restaurants.create') }}" class="btn btn-primary">Add Restaurant</a>
</div>

<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Address</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($restaurants as $restaurant)
        <tr>
            <td>{{ $restaurant->id }}</td>
            <td>{{ $restaurant->name }}</td>
            <td>{{ $restaurant->address }}</td>
            <td>
                @if($restaurant->image)
                    <img src="{{ asset('images/'.$restaurant->image) }}" width="60">
                @endif
            </td>
            <td>
                <a href="{{ route('restaurants.edit', $restaurant->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="{{ route('restaurants.delete', $restaurant->id) }}" class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
