<?php

namespace App\Filament\Widgets;

use App\Models\Property;
use App\Models\Booking;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalProperties = Property::count();
        $totalBookings = Booking::count();
        $totalUsers = User::count();
        $upcomingBookings = Booking::where('start_date', '>', now())->count();

        $totalRevenue = Booking::with('property')->get()->sum(function ($booking) {
            $days = $booking->start_date->diffInDays($booking->end_date);
            return $booking->property->price_per_night * $days;
        });

        return [
            Stat::make('Total Propriétés', $totalProperties)
                ->description('Propriétés dans le système')
                ->descriptionIcon('heroicon-m-home')
                ->color('primary')
                ->chart([7, 12, 15, 18, 20, 22, $totalProperties]),

            Stat::make('Réservations Totales', $totalBookings)
                ->description('Dont ' . $upcomingBookings . ' à venir')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('success')
                ->chart([5, 10, 15, 20, 25, 30, $totalBookings]),

            Stat::make('Utilisateurs', $totalUsers)
                ->description('Utilisateurs inscrits')
                ->descriptionIcon('heroicon-m-users')
                ->color('warning')
                ->chart([3, 5, 8, 10, 12, 14, $totalUsers]),

            Stat::make('Revenu Total', number_format($totalRevenue, 2) . ' €')
                ->description('Chiffre d\'affaires total')
                ->descriptionIcon('heroicon-m-currency-euro')
                ->color('info'),
        ];
    }
}
