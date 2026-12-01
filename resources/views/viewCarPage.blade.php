@extends('layouts.app')

@section('title', 'Car List')

@section('content')
    @can('update-car')
        <div class="wedo text-right pr-5">
            <a href="{{ route('updateCar') }}" class="brand-btn">Update Car Inventory</a>
        </div>
    @endcan

    @if ($brands->isEmpty())
        <section class="wedo py-5">
            <div class="container">
                <div class="titlepage">
                    <h2>Our Collection</h2>
                    <p>We're preparing our car collection. Please check back soon.</p>
                </div>
            </div>
        </section>
    @else
        <div class="brand-section text-center">
            @foreach ($brands as $brand)
                <a class="brand-btn" href="#brand-{{ $brand->id }}">{{ $brand->brandName }}</a>
            @endforeach
        </div>

        @foreach ($brands as $brand)
            <section id="brand-{{ $brand->id }}" class="wedo brand-section">
                <div class="container">
                    <div class="titlepage">
                        <h2>{{ $brand->brandName }}</h2>
                        <p>{{ $brand->description }}</p>
                    </div>
                    <div class="row">
                        <div class="col-md-10 offset-md-1">
                            <div class="row">
                                @foreach ($brand->categories as $category)
                                    @include('partials.carCard')
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endforeach
    @endif
@endsection
