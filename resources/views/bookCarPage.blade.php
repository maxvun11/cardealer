@extends('layouts.app')

@section('title', 'Book Car Form')

@section('content')
    <div class="container" id="booking-container">
        <h1>Book Your Car View Appointment</h1>
        <p class="mb-3">{{ $carModel->modelName }}</p>
        <form method="POST" action="{{ route('carviews.store', $carModel) }}">
            @csrf
            @include('partials.bookingFields')
            <button type="submit">Book Car View</button>
        </form>
    </div>
@endsection
