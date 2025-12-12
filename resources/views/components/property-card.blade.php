@props(['property'])

<div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
    <div class="p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $property->name }}</h3>
        <p class="text-gray-600 mb-4 line-clamp-3">{{ $property->description }}</p>

        <div class="flex items-center justify-between mt-4">
            <span class="text-2xl font-bold text-primary">{{ number_format($property->price_per_night, 2) }} €</span>
            <span class="text-sm text-gray-500">/ nuit</span>
        </div>

        <a href="{{ route('properties.show', $property) }}"
           class="mt-4 block w-full bg-primary hover:bg-secondary text-white text-center font-semibold py-2 px-4 rounded transition-colors duration-300">
            Voir les détails
        </a>
    </div>
</div>
