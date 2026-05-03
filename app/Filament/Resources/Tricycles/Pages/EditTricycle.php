<?php

namespace App\Filament\Resources\Tricycles\Pages;

use App\Filament\Resources\Tricycles\TricycleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTricycle extends EditRecord
{
    protected static string $resource = TricycleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
