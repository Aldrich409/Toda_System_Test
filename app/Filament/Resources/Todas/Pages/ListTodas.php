<?php

namespace App\Filament\Resources\Todas\Pages;

use App\Filament\Resources\Todas\TodaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTodas extends ListRecords
{
    protected static string $resource = TodaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
