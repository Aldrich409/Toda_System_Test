<?php

namespace App\Filament\Widgets;

use App\Models\Driver;
use App\Models\Toda;
use App\Models\Tricycle;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends BaseWidget
{
    // Make this widget span the entire width of the page
    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        return [
            Stat::make('Registered TODAs', Toda::count(0))
                ->description('Total operational TODAs in the LGU')
                ->descriptionIcon('heroicon-m-building-storefront')
                ->color('primary'),

            Stat::make('Active Drivers', Driver::query()->where('status', 'active')->count())
                ->description('Currently cleared for operation')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),

            Stat::make('Registered Tricycles', Tricycle::count(0))
                ->description('Total franchised vehicles on record')
                ->descriptionIcon('heroicon-m-truck')
                ->color('warning'),
        ];
    }

    public static function canAccess(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = \Illuminate\Support\Facades\Auth::user();

        return $user ? $user->isAdmin() : false;
    }
}