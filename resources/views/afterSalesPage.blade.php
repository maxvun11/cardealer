@extends('layouts.app')

@section('title', 'After Sales Appointment Form')

@section('content')
    <div class="container" id="booking-container">
        <h1>Book Your Car Service Appointment</h1>
        <form method="POST" action="{{ route('appointments.store') }}">
            @csrf
            @include('partials.bookingFields')
            <div class="form-group">
                <label for="description">Description:</label>
                <input type="text" id="description" name="description" value="{{ old('description') }}" maxlength="500" required>
            </div>
            <button type="submit">Book Appointment</button>
        </form>
    </div>
@endsection
