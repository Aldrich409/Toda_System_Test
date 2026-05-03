<?php

namespace App\Filament\Resources\Todas;

use App\Filament\Resources\Todas\Pages;
use App\Models\Toda;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;

class TodaResource extends Resource
{
    protected static ?string $model = Toda::class;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-rectangle-stack';

    // Enables the Global Search bar for the TODA name
    protected static ?string $recordTitleAttribute = 'name';

   
   public static function canAccess(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = \Illuminate\Support\Facades\Auth::user();

        return $user ? $user->isAdmin() : false;
    }
    
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('TODA Name')
                    ->placeholder('e.g., Angono Market TODA'),
                TextInput::make('president_name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('contact_number')
                    ->required()
                    ->tel()
                    ->maxLength(255),
                TextInput::make('terminal_location')
                    ->required()
                    ->maxLength(255)
                    ->label('Pila/Terminal Location'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('TODA Name'),
                TextColumn::make('president_name')
                    ->searchable()
                    ->label('President'),
                TextColumn::make('contact_number')
                    ->label('Contact'),
                TextColumn::make('terminal_location')
                    ->searchable()
                    ->label('Terminal/Pila Location'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTodas::route('/'),
            'create' => Pages\CreateToda::route('/create'),
            'edit' => Pages\EditToda::route('/{record}/edit'),
        ];
    }
}