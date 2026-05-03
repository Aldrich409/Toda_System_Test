<?php

namespace App\Filament\Resources\Todas\Pages;

use App\Filament\Resources\Todas\TodaResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewToda extends ViewRecord
{
    protected static string $resource = TodaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
