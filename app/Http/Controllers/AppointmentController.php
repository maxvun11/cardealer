<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\CarView;
use App\Models\Contact;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::orderByDesc('date')->get();
        $carViews = CarView::with('carModel')->orderByDesc('date')->get();
        $contacts = Contact::latest()->get();

        return view('viewAppointmentPage', compact('appointments', 'carViews', 'contacts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|max:191',
            'date' => 'required|date|after:today',
            'time' => 'required|date_format:H:i',
            'description' => 'required|string|max:500',
        ]);

        Appointment::create($validated);

        return redirect()->back()->with('success', 'Appointment booked successfully!');
    }
}
