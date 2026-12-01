@extends('layouts.app')

@section('title', 'Update Car Inventory')

@section('content')
    <div class="container py-5">
        <h1 class="text-center">Update Car Inventory - Brand</h1>
        <table class="table table-bordered table-striped text-center">
            <thead>
                <tr>
                    <th>Brand</th>
                    <th colspan="2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($brands as $brand)
                    <tr>
                        <td class="align-middle"><b>{{ $brand->brandName }}</b></td>
                        <td><a class="btn btn-dark btn-sm" href="{{ route('updateCategory', $brand) }}">Update</a></td>
                        <td>
                            <form action="{{ route('deleteBrand', $brand) }}" method="POST" onsubmit="return confirm('Delete this brand and all its categories and models?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $brands->links() }}

        <div class="text-center">
            <a href="{{ route('createBrandForm') }}" class="btn btn-success">Create New Brand</a>
        </div>
    </div>
@endsection
