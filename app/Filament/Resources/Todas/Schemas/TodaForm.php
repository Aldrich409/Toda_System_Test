<?php

namespace App\Filament\Resources\Todas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TodaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('president_name')
                    ->required(),
                TextInput::make('contact_number')
                    ->required(),
                TextInput::make('terminal_location')
                    ->required(),
            ]);
    }
}
