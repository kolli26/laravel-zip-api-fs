<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CountyController;
use App\Http\Controllers\ZipCodeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/zip-codes', [ZipCodeController::class, 'index'])->name('zip-codes.index');
Route::get('/zip-codes/export/csv', [ZipCodeController::class, 'exportCsv'])->name('zip-codes.export.csv');
Route::get('/zip-codes/export/pdf', [ZipCodeController::class, 'exportPdf'])->name('zip-codes.export.pdf');
Route::post('/zip-codes/export/email-pdf', [ZipCodeController::class, 'emailPdf'])->name('zip-codes.export.email-pdf');
Route::get('/counties', [CountyController::class, 'index'])->name('counties.index');
Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
Route::get('/counties/export/csv', [CountyController::class, 'exportCsv'])->name('counties.export.csv');
Route::get('/counties/export/pdf', [CountyController::class, 'exportPdf'])->name('counties.export.pdf');
Route::get('/cities/export/csv', [CityController::class, 'exportCsv'])->name('cities.export.csv');
Route::get('/cities/export/pdf', [CityController::class, 'exportPdf'])->name('cities.export.pdf');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/zip-codes/create', [ZipCodeController::class, 'create'])->name('zip-codes.create');
    Route::post('/zip-codes', [ZipCodeController::class, 'store'])->name('zip-codes.store');
    Route::get('/zip-codes/{zip_code}/edit', [ZipCodeController::class, 'edit'])->name('zip-codes.edit');
    Route::put('/zip-codes/{zip_code}', [ZipCodeController::class, 'update'])->name('zip-codes.update');
    Route::patch('/zip-codes/{zip_code}', [ZipCodeController::class, 'update']);
    Route::delete('/zip-codes/{zip_code}', [ZipCodeController::class, 'destroy'])->name('zip-codes.destroy');

    Route::get('/counties/create', [CountyController::class, 'create'])->name('counties.create');
    Route::post('/counties', [CountyController::class, 'store'])->name('counties.store');
    Route::get('/counties/{county}/edit', [CountyController::class, 'edit'])->name('counties.edit');
    Route::put('/counties/{county}', [CountyController::class, 'update'])->name('counties.update');
    Route::patch('/counties/{county}', [CountyController::class, 'update']);
    Route::delete('/counties/{county}', [CountyController::class, 'destroy'])->name('counties.destroy');

    Route::get('/cities/create', [CityController::class, 'create'])->name('cities.create');
    Route::post('/cities', [CityController::class, 'store'])->name('cities.store');
    Route::get('/cities/{city}/edit', [CityController::class, 'edit'])->name('cities.edit');
    Route::put('/cities/{city}', [CityController::class, 'update'])->name('cities.update');
    Route::patch('/cities/{city}', [CityController::class, 'update']);
    Route::delete('/cities/{city}', [CityController::class, 'destroy'])->name('cities.destroy');
});

require __DIR__.'/auth.php';
