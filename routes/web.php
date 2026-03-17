<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index'); 
})->name('home');

Route::get('/properties/{id}', function ($id) {
    
    $properties = [
        1 => [
            'title' => 'Rustic Cabin',
            'location' => 'Claraburgh, Tunisia',
            'price' => 199,
            'beds' => 4,
            'baths' => 1,
            'description' => 'Experience a cozy getaway in this charming rustic cabin, featuring original woodwork and modern comforts.'
        ],
        2 => [
            'title' => 'Modern Villa',
            'location' => 'Casablanca, Morocco',
            'price' => 56,
            'beds' => 1,
            'baths' => 2,
            'description' => 'A sleek, modern villa perfect for solo travelers or couples looking for a luxury stay.'
        ],
        3 => [
            'title' => 'Luxury Villa',
            'location' => 'Santorini, Greece',
            'price' => 618,
            'beds' => 4,
            'baths' => 1,
            'description' => 'Breathtaking ocean views and high-end amenities await you in this stunning luxury retreat.'
        ],
        4 => [
            'title' => 'Luxury Villa Pro',
            'location' => 'Bali, Indonesia',
            'price' => 720,
            'beds' => 6,
            'baths' => 4,
            'description' => 'Massive estate with a private pool and enough space for the whole family.'
        ],
        5 => [
            'title' => 'Beach House',
            'location' => 'Malibu, USA',
            'price' => 350,
            'beds' => 3,
            'baths' => 2,
            'description' => 'Live right on the water in this bright and airy beachfront paradise.'
        ],
        6 => [
            'title' => 'City Loft',
            'location' => 'New York, USA',
            'price' => 120,
            'beds' => 2,
            'baths' => 1,
            'description' => 'Stylish loft in the heart of the city, close to all the best shops and restaurants.'
        ],
    ];
    $propertyData = $properties[$id];
    
    return view('property-details', ['property' => $propertyData]);
})->name('properties.show');