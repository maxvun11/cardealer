@extends('layouts.app')

@section('title', 'Create Brand')

@section('content')
    <div class="container" id="booking-container">
        <h1>Create New Brand</h1>
        <form action="{{ route('createBrand') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="brand">Brand:</label>
                <input type="text" id="brand" name="brand" value="{{ old('brand') }}" maxlength="191" required>
            </div>
            <div class="form-group">
                <label for="brand_desc">Description:</label>
                <input type="text" id="brand_desc" name="brand_desc" value="{{ old('brand_desc') }}" maxlength="191" required>
            </div>
            <div class="form-group">
                <label for="brandImageURL">Image URL:</label>
                <input type="url" id="brandImageURL" name="brandImageURL" value="{{ old('brandImageURL') }}" maxlength="191" required>
            </div>
            <button type="submit">Create Brand</button>
        </form>
    </div>
@endsection
