@extends('layouts.app')

@section('title', 'View Appointments')

@section('content')
    <div class="wedo py-5">
        <div class="container">
            <h1 class="mb-4">Maintenance Appointment List</h1>
            <div class="table-responsive">
                <table class="table table-striped table-sm">
                    <thead class="thead-dark">
                        <tr><th>#</th><th>Name</th><th>Email</th><th>Date</th><th>Time</th><th>Description</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($appointments as $appointment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $appointment->name }}</td>
                                <td>{{ $appointment->email }}</td>
                                <td>{{ $appointment->date }}</td>
                                <td>{{ $appointment->time }}</td>
                                <td>{{ $appointment->description }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <h1 class="mb-4 mt-5">Car Viewing Appointments</h1>
            <div class="table-responsive">
                <table class="table table-striped table-sm">
                    <thead class="thead-dark">
                        <tr><th>#</th><th>Name</th><th>Email</th><th>Date</th><th>Time</th><th>Car Model</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($carViews as $carView)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $carView->name }}</td>
                                <td>{{ $carView->email }}</td>
                                <td>{{ $carView->date }}</td>
                                <td>{{ $carView->time }}</td>
                                <td>{{ $carView->carModel?->modelName ?? 'Model removed' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <h1 class="mb-4 mt-5">Contact Messages</h1>
            <div class="table-responsive">
                <table class="table table-striped table-sm">
                    <thead class="thead-dark">
                        <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Received</th><th>Message</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($contacts as $contact)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $contact->full_name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td>{{ $contact->phone_number }}</td>
                                <td>{{ $contact->created_at->toDateString() }}</td>
                                <td>{{ $contact->message }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
