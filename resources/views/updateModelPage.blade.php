@extends('layouts.app')

@section('title', 'Update Car Inventory')

@section('content')
    <div class="container py-5">
        <h1 class="text-center">Update Car Inventory - {{ $brand->brandName }}</h1>
        <div class="table-responsive">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Model</th>
                        <th colspan="3">Description</th>
                        <th colspan="2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        @php($rows = max(1, $category->carModels->count()))
                        @for ($i = 0; $i < $rows; $i++)
                            <tr>
                                @if ($i === 0)
                                    <td rowspan="{{ $rows }}" class="align-middle">
                                        <p><b>{{ $category->categoryName }}</b></p>
                                        <a href="{{ $category->brochureLink }}" target="_blank" rel="noopener">Brochure</a> |
                                        <a href="{{ $category->imageURL }}" target="_blank" rel="noopener">Image</a>
                                        <form class="mt-2" action="{{ route('deleteCategory', $category) }}" method="POST" onsubmit="return confirm('Delete this category and all its models?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm" type="submit">Delete category</button>
                                        </form>
                                    </td>
                                @endif
                                @if ($model = $category->carModels->get($i))
                                    <td>{{ $model->modelName }}</td>
                                    <td>{{ $model->description }}</td>
                                    <td>{{ $model->description2 ?? '-' }}</td>
                                    <td>{{ $model->description3 ?? '-' }}</td>
                                    <td><a class="btn btn-dark btn-sm" href="{{ route('updateCarForm', $model) }}">Edit</a></td>
                                    <td>
                                        <form action="{{ route('deleteCar', $model) }}" method="POST" onsubmit="return confirm('Delete this model?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                        </form>
                                    </td>
                                @else
                                    <td colspan="6" class="align-middle">No models available for this category</td>
                                @endif
                            </tr>
                        @endfor
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $categories->links() }}

        <div class="text-center">
            <a href="{{ route('createCarForm', $brand) }}" class="btn btn-success">Create New Car</a>
        </div>
    </div>
@endsection
