<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CarViewController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CarController::class, 'showHome'])->name('home');
Route::view('/aboutUsPage', 'aboutUsPage')->name('aboutUs');
Route::get('/viewCarPage', [CarController::class, 'showAllCar'])->name('viewCar');
Route::get('/carDetailPage/{category}', [CarController::class, 'showCarDetail'])->name('carDetailPage');
Route::post('/contacts/submit', [ContactController::class, 'submit'])->middleware('throttle:5,1')->name('contacts.submit');

Route::middleware('guest')->group(function () {
    Route::view('/loginPage', 'loginPage')->name('login');
    Route::post('/loginPage', [LoginController::class, 'login']);
    Route::view('/loginPage/reg', 'registerPage')->name('register');
    Route::post('/registerPage', [RegisterController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/bookCarPage/{carModel}', [CarViewController::class, 'create'])->name('bookCarPage');
    Route::post('/bookCarPage/{carModel}', [CarViewController::class, 'store'])->name('carviews.store');
    Route::view('/afterSalesPage', 'afterSalesPage')->name('afterSales');
    Route::post('/afterSalesPage', [AppointmentController::class, 'store'])->name('appointments.store');
});

Route::middleware(['auth', 'can:update-car'])->group(function () {
    Route::get('/updateCarPage', [CarController::class, 'showUpdatePage'])->name('updateCar');
    Route::get('/updateCarPage/{brand}', [CarController::class, 'showCategoryUpdatePage'])->name('updateCategory');
    Route::view('/createBrandFormPage', 'createBrandFormPage')->name('createBrandForm');
    Route::post('/createBrand', [CarController::class, 'createBrand'])->name('createBrand');
    Route::get('/createCarFormPage/{brand}', [CarController::class, 'showCreateModelPage'])->name('createCarForm');
    Route::post('/createCar/{brand}', [CarController::class, 'createCar'])->name('createCar');
    Route::get('/updateCarFormPage/{carModel}', [CarController::class, 'showUpdateModelPage'])->name('updateCarForm');
    Route::put('/updateCarModel/{carModel}', [CarController::class, 'updateCar'])->name('updateModel');
    Route::delete('/brands/{brand}', [CarController::class, 'deleteBrand'])->name('deleteBrand');
    Route::delete('/categories/{category}', [CarController::class, 'deleteCategory'])->name('deleteCategory');
    Route::delete('/cars/{carModel}', [CarController::class, 'deleteCar'])->name('deleteCar');
    Route::get('/viewAppointmentPage', [AppointmentController::class, 'index'])->name('viewAppointmentPage');
});
