<?php

namespace App\Filament\Resources\Todas\Pages;

use App\Filament\Resources\Todas\TodaResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditToda extends EditRecord
{
    protected static string $resource = TodaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
