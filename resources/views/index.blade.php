@extends('layout.main')

@section('content')
    <div class="max-w-7xl mx-auto px-16 py-12">
        <h1 class="text-3xl font-bold mb-2">Explore Stays</h1>
        <p class="text-gray-500 mb-10">Book unique places to stay.</p>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <x-listing-card id="1" title="Rustic Cabin" price="199" beds="4" baths="1" image="https://images.unsplash.com/photo-1518791841217-8f162f1e1131?auto=format&fit=crop&w=400" />
                <x-listing-card id="2" title="Modern Villa" price="56" beds="1" baths="2" image="https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=400" />
                <x-listing-card id="3" title="Luxury Villa" price="618" beds="4" baths="1" image="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=400" />
                <x-listing-card id="4" title="Luxury Villa" price="720" beds="6" baths="4" image="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=400" />
                <x-listing-card id="5" title="Beach House" price="350" beds="3" baths="2" image="https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?auto=format&fit=crop&w=400" />
                <x-listing-card id="6" title="City Loft" price="120" beds="2" baths="1" image="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=400" />
            </div>
    </div>
@endsection
