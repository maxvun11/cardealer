@extends('layouts.app')

@section('title', 'Update Car')

@section('content')
    <div class="container" id="booking-container">
        <h1>Update Car</h1>
        <form action="{{ route('updateModel', $carModel) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="categorySelect">Category:</label>
                <select id="categorySelect" name="category_id" class="form-control" required>
                    @foreach ($categories as $option)
                        <option value="{{ $option->id }}" @selected(old('category_id', $category->id) == $option->id)>{{ $option->categoryName }}</option>
                    @endforeach
                </select>
            </div>
            <p class="text-left mb-2">Brochure and image apply to every model in {{ $category->categoryName }}.</p>
            @include('partials.mediaFields')
            @include('partials.modelFields')
            <button type="submit">Update Car</button>
        </form>
    </div>
@endsection
