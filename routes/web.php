<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $properties = \App\Models\Property::all();
    return view('index', compact('properties'));
})->name('home');

Route::get('/properties/{id}', function ($id) {
    $property = \App\Models\Property::findOrFail($id);
    return view('property-details', compact('property'));
})->name('properties.show');