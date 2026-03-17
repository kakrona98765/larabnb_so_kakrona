@props(['id', 'title', 'price', 'beds', 'baths', 'image'])

<div class="group cursor-pointer">
    <a href="{{ route('properties.show', ['id' => $id]) }}">
        <div class="overflow-hidden rounded-xl mb-2">
            <img src="{{ $image }}" class="w-full aspect-square object-cover group-hover:scale-105 transition duration-300">
        </div>
        <div class="flex justify-between items-start text-sm">
            <h3 class="font-bold text-gray-900 truncate mr-2">{{ $title }}</h3>
            <span class="text-gray-900 font-semibold whitespace-nowrap">${{ $price }}</span>
        </div>
        <p class="text-gray-400 text-[12px]">{{ $beds }} beds • {{ $baths }} baths</p>
    </a>
</div>