@extends('layouts.app')

@section('title', $category->categoryName)

@section('content')
    <div class="container my-5">
        <div class="banner-container d-flex justify-content-center align-items-center mb-5"
            style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('{{ $category->imageURL }}'), url('{{ asset('images/banner.jpg') }}');">
            <a class="read_more" href="{{ $category->brochureLink }}" target="_blank" rel="noopener">Download Brochure</a>
        </div>
        <h1 class="text-center" style="font-weight: bold; font-size: 56px;">{{ $category->categoryName }}</h1>

        <h3 class="mt-5">Different Models</h3>
        <table class="table table-striped mt-3">
            <thead>
                <tr>
                    <th>Model</th>
                    <th>Description</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($category->carModels as $model)
                    <tr>
                        <td class="align-middle">{{ $model->modelName }}</td>
                        <td>
                            @foreach (array_filter([$model->description, $model->description2, $model->description3]) as $line)
                                <p>{{ $line }}</p>
                            @endforeach
                        </td>
                        <td class="text-center align-middle">
                            <a href="{{ route('bookCarPage', $model) }}" class="btn btn-dark btn-sm">Book for Car View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No models available yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
