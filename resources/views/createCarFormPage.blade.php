@extends('layouts.app')

@section('title', 'Create Car')

@section('content')
    <div class="container" id="booking-container">
        <h1>Create Car - {{ $brand->brandName }}</h1>
        <form action="{{ route('createCar', $brand) }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="categorySelect">Category:</label>
                <select name="category_id" id="categorySelect" class="form-control">
                    @foreach ($brand->categories as $option)
                        <option value="{{ $option->id }}" @selected(old('category_id') == $option->id)>{{ $option->categoryName }}</option>
                    @endforeach
                    <option value="new" @selected(old('category_id') === 'new')>Create New Category</option>
                </select>
            </div>
            <fieldset id="newCategoryFields">
                <div class="form-group">
                    <label for="category">New Category:</label>
                    <input type="text" id="category" name="category" value="{{ old('category') }}" maxlength="191" required>
                </div>
                @include('partials.mediaFields', ['category' => null])
            </fieldset>
            @include('partials.modelFields', ['carModel' => null])
            <button type="submit">Create Car</button>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        const select = document.getElementById('categorySelect');
        const fields = document.getElementById('newCategoryFields');
        // A disabled fieldset is neither validated nor submitted by the browser.
        const toggle = () => { fields.hidden = fields.disabled = select.value !== 'new'; };

        select.addEventListener('change', toggle);
        toggle();
    </script>
@endsection
