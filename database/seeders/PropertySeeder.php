<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Property;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $data = [
            [
                'title' => 'Rustic Cabin',
                'location' => 'Claraburgh, Tunisia',
                'price' => 199,
                'beds' => 4,
                'baths' => 1,
                'description' => 'Experience a cozy getaway in this charming rustic cabin.',
                'image' => 'https://images.unsplash.com/photo-1518791841217-8f162f1e1131?auto=format&fit=crop&w=400'
            ],
            [
                'title' => 'Modern Villa',
                'location' => 'Casablanca, Morocco',
                'price' => 56,
                'beds' => 1,
                'baths' => 2,
                'description' => 'A sleek, modern villa perfect for solo travelers.',
                'image' => 'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=400'
            ],
            [
                'title' => 'Luxury Villa',
                'location' => 'Santorini, Greece',
                'price' => 618,
                'beds' => 4,
                'baths' => 1,
                'description' => 'Breathtaking ocean views and high-end amenities.',
                'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=400'
            ],
            [
                'title' => 'Luxury Villa Pro',
                'location' => 'Bali, Indonesia',
                'price' => 720,
                'beds' => 6,
                'baths' => 4,
                'description' => 'Massive estate with a private pool.',
                'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=400'
            ],
            [
                'title' => 'Beach House',
                'location' => 'Malibu, USA',
                'price' => 350,
                'beds' => 3,
                'baths' => 2,
                'description' => 'Live right on the water in this beachfront paradise.',
                'image' => 'https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?auto=format&fit=crop&w=400'
            ],
            [
                'title' => 'City Loft',
                'location' => 'New York, USA',
                'price' => 120,
                'beds' => 2,
                'baths' => 1,
                'description' => 'Stylish loft in the heart of the city.',
                'image' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=400'
            ],
        ];

        foreach ($data as $item) {
            Property::create($item);
        }
    }
}
