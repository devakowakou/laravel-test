<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $property->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $property->name }}</h3>
                        <p class="text-3xl font-bold text-primary">{{ number_format($property->price_per_night, 2) }} € / nuit</p>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-lg font-semibold mb-2">Description</h4>
                        <p class="text-gray-700">{{ $property->description }}</p>
                    </div>

                    @auth
                        <div class="mt-8 border-t pt-6">
                            <h4 class="text-lg font-semibold mb-4">Réserver cette propriété</h4>
                            @livewire('booking-manager', ['propertyId' => $property->id])
                        </div>
                    @else
                        <div class="mt-8 border-t pt-6">
                            <p class="text-gray-600">
                                <a href="{{ route('login') }}" class="text-primary hover:text-secondary underline">Connectez-vous</a>
                                pour réserver cette propriété.
                            </p>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
