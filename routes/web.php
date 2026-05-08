<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CityController;

Route::get('/', [CountryController::class, 'index']);

Route::get('/country', [CountryController::class, 'index']);
Route::post('/save-country', [CountryController::class, 'store'])->name('country.store');

Route::get('/showdata', [CountryController::class, 'showData']);

Route::get('/country/edit/{id}', [CountryController::class, 'edit'])->name('country.edit');

Route::post('/country/update/{id}', [CountryController::class, 'update'])->name('country.update');

Route::delete('/country/delete/{id}', [CountryController::class, 'destroy'])->name('country.delete');

Route::get('/country/{id}/cities', [CountryController::class, 'manageCities']);

Route::post('/city/store', [CityController::class, 'storeCity']);

Route::get('/city/delete/{id}', [CityController::class, 'destroy']);