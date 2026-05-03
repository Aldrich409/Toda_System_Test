<?php

namespace App\Filament\Resources\Tricycles\Pages;

use App\Filament\Resources\Tricycles\TricycleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTricycles extends ListRecords
{
    protected static string $resource = TricycleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
