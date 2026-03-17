@extends('layout.main')

@section('content')
<div class="max-w-7xl mx-auto px-16 py-10">
    <h1 class="text-3xl font-bold mb-2 text-gray-900">{{ $property['title'] }}</h1>
    <div class="flex items-center space-x-4 text-sm text-gray-600 mb-6">
        <span>📍 {{ $property['location'] }}</span>
        <span>⭐ New Listing</span>
        <span>👤 Hosted by Test User</span>
    </div>

    <div class="grid grid-cols-4 grid-rows-2 gap-2 h-[500px] rounded-2xl overflow-hidden mb-12">
        <div class="col-span-2 row-span-2 bg-gray-100 flex items-center justify-center text-3xl text-gray-400 font-bold border">Main Photo</div>
        <div class="bg-gray-200 flex items-center justify-center text-lg text-gray-500 font-bold border">Bedroom</div>
        <div class="bg-gray-200 flex items-center justify-center text-lg text-gray-500 font-bold border">Kitchen</div>
        <div class="bg-gray-200 flex items-center justify-center text-lg text-gray-500 font-bold border">Bathroom</div>
        <div class="bg-gray-200 flex items-center justify-center text-lg text-gray-500 font-bold border">View</div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-16">
        <div class="md:col-span-2">
            <div class="border-b pb-6 mb-6">
                <h2 class="text-2xl font-semibold mb-4">About this space</h2>
                <div class="flex space-x-6 text-gray-700">
                    <span class="flex items-center">🛏️ {{ $property['beds'] }} Bedrooms</span>
                    <span class="flex items-center">🚿 {{ $property['baths'] }} Bathrooms</span>
                </div>
            </div>
            
            <div class="space-y-4 text-gray-700 leading-relaxed">
                <p>{{ $property['description'] }}</p>
            </div>
        </div>

        <div class="border rounded-2xl p-6 shadow-xl h-fit sticky top-8 bg-white">
            <div class="text-2xl font-bold mb-6">${{ $property['price'] }} <span class="text-base font-normal text-gray-500">/ night</span></div>
            
            <div class="border rounded-xl mb-4 overflow-hidden">
                <div class="grid grid-cols-2 border-b">
                    <div class="p-3 border-r hover:bg-gray-50 cursor-pointer">
                        <label class="block text-[10px] font-extrabold uppercase text-gray-900">Check-in</label>
                        <input type="text" placeholder="Add date" class="w-full text-sm outline-none bg-transparent">
                    </div>
                    <div class="p-3 hover:bg-gray-50 cursor-pointer">
                        <label class="block text-[10px] font-extrabold uppercase text-gray-900">Check-out</label>
                        <input type="text" placeholder="Add date" class="w-full text-sm outline-none bg-transparent">
                    </div>
                </div>
            </div>

            <button class="w-full bg-[#FF385C] text-white font-bold py-3.5 rounded-xl hover:bg-[#E31C5F] transition active:scale-95">
                Reserve Now
            </button>
            <p class="text-center text-gray-400 text-xs mt-4">You won't be charged yet</p>
        </div>
    </div>
</div>
@endsection