<?php

namespace App\Filament\Widgets;

use App\Models\Driver;
use Filament\Widgets\ChartWidget;

class DriverStatusChart extends ChartWidget
{
    protected  ?string $heading = 'Driver Status Overview';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Drivers',
                    'data' => [
                        Driver::query()->where('status', 'active')->count(),
                        Driver::query()->where('status', 'suspended')->count(),
                        Driver::query()->where('status', 'revoked')->count(),
                    ],
                    'backgroundColor' => [
                        '#10b981', // Emerald/Success
                        '#f59e0b', // Amber/Warning
                        '#ef4444', // Red/Danger
                    ],
                ],
            ],
            'labels' => ['Active', 'Suspended', 'Revoked'],
        ];
    }

    protected function getType(): string
    {
        // You can change this to 'bar', 'line', or 'pie'
        return 'line';
    }

    public static function canAccess(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = \Illuminate\Support\Facades\Auth::user();

        return $user ? $user->isAdmin() : false;
    }
}