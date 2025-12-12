<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Message de bienvenue -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-gradient-to-r from-primary to-secondary text-white">
                    <h3 class="text-2xl font-bold mb-2">Bienvenue, {{ Auth::user()->name }} !</h3>
                    <p class="text-white/90">Gérez vos réservations et découvrez de nouvelles propriétés</p>
                </div>
            </div>

            <!-- Statistiques rapides -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm">Réservations totales</p>
                                <p class="text-3xl font-bold text-primary">{{ Auth::user()->bookings()->count() }}</p>
                            </div>
                            <div class="bg-primary/10 p-3 rounded-full">
                                <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm">Réservations à venir</p>
                                <p class="text-3xl font-bold text-secondary">{{ Auth::user()->bookings()->where('start_date', '>', now())->count() }}</p>
                            </div>
                            <div class="bg-secondary/10 p-3 rounded-full">
                                <svg class="w-8 h-8 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm">Propriétés disponibles</p>
                                <p class="text-3xl font-bold text-primary">{{ \App\Models\Property::count() }}</p>
                            </div>
                            <div class="bg-primary/10 p-3 rounded-full">
                                <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mes réservations -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Mes Réservations</h3>

                    @php
                        $bookings = Auth::user()->bookings()->with('property')->latest()->get();
                    @endphp

                    @forelse($bookings as $booking)
                        <div class="border-b border-gray-200 py-4 last:border-b-0">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900">{{ $booking->property->name }}</h4>
                                    <p class="text-sm text-gray-600 mt-1">
                                        Du {{ $booking->start_date->format('d/m/Y') }} au {{ $booking->end_date->format('d/m/Y') }}
                                    </p>
                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ $booking->start_date->diffInDays($booking->end_date) }} nuit(s)
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-primary">
                                        {{ number_format($booking->property->price_per_night * $booking->start_date->diffInDays($booking->end_date), 2) }} €
                                    </p>
                                    @if($booking->start_date->isFuture())
                                        <span class="inline-block mt-2 px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                                            À venir
                                        </span>
                                    @elseif($booking->end_date->isPast())
                                        <span class="inline-block mt-2 px-3 py-1 text-xs font-semibold text-gray-700 bg-gray-100 rounded-full">
                                            Terminé
                                        </span>
                                    @else
                                        <span class="inline-block mt-2 px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">
                                            En cours
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <p class="mt-2 text-gray-600">Vous n'avez pas encore de réservation</p>
                            <a href="{{ route('properties.index') }}" class="mt-4 inline-block bg-primary hover:bg-secondary text-white font-semibold py-2 px-6 rounded-lg transition-colors duration-300">
                                Découvrir les propriétés
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
