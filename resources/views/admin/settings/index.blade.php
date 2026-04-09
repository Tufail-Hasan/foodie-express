@extends('layouts.app')

@section('content')

<div class="container">
    <h3>Settings</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Site Name</label>
            <input type="text" name="site_name" class="form-control"
                value="{{ $setting->site_name ?? '' }}">
        </div>

        <div class="mb-3">
            <label>Logo</label>
            <input type="file" name="logo" class="form-control">

            @if(!empty($setting->logo))
                <img src="{{ asset('uploads/'.$setting->logo) }}" width="100" class="mt-2">
            @endif
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                value="{{ $setting->email ?? '' }}">
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control"
                value="{{ $setting->phone ?? '' }}">
        </div>

        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control">{{ $setting->address ?? '' }}</textarea>
        </div>

        <button class="btn btn-primary">Save Settings</button>
    </form>
</div>

@endsection
