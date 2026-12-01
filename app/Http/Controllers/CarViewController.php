<?php

namespace App\Http\Controllers;

use App\Models\CarModel;
use Illuminate\Http\Request;

class CarViewController extends Controller
{
    public function create(CarModel $carModel)
    {
        return view('bookCarPage', compact('carModel'));
    }

    public function store(Request $request, CarModel $carModel)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|max:191',
            'date' => 'required|date|after:today',
            'time' => 'required|date_format:H:i',
        ]);

        $carModel->carViews()->create($validated);

        return redirect()->route('carDetailPage', $carModel->car_categories_id)->with('success', 'Car view booking created successfully!');
    }
}
