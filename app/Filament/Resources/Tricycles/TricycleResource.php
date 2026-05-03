<?php

namespace App\Filament\Resources\Tricycles;

use App\Filament\Resources\Tricycles\Pages\CreateTricycle;
use App\Filament\Resources\Tricycles\Pages\EditTricycle;
use App\Filament\Resources\Tricycles\Pages\ListTricycles;
use App\Models\Tricycle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;

class TricycleResource extends Resource
{
    protected static ?string $model = Tricycle::class;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-truck';

    protected static ?string $recordTitleAttribute = 'body_number';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('driver_id')
                    ->relationship('driver', 'license_number') 
                    ->required()
                    ->label('Assign to Driver (License No.)'),
                TextInput::make('body_number')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->label('LGU Body Number'),
                TextInput::make('plate_number')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                DatePicker::make('franchise_expiry_date')
                    ->required()
                    ->label('Franchise Expiration'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('body_number')
                    ->searchable()
                    ->sortable()
                    ->label('Body Number'),
                TextColumn::make('plate_number')
                    ->searchable(),
                TextColumn::make('driver.last_name') 
                    ->label('Driver')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('franchise_expiry_date')
                    ->date()
                    ->sortable()
                    ->color(fn ($state) => now()->diffInDays($state, false) < 30 ? 'danger' : 'success') 
                    ->label('Expiration'),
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
            'index' => ListTricycles::route('/'),
            'create' => CreateTricycle::route('/create'),
            'edit' => EditTricycle::route('/{record}/edit'),
        ];
    }
}