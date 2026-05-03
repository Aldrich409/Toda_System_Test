<?php
namespace App\Filament\Resources\Drivers;


use App\Filament\Resources\Drivers\Pages;
use App\Models\Driver;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;

class DriverResource extends Resource
{
    protected static ?string $model = Driver::class;

    protected static \BackedEnum | string | null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'license_number';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('toda_id')
                    ->relationship('toda', 'name') 
                    ->required()
                    ->label('Assign to TODA'),
                TextInput::make('first_name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('last_name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('license_number')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('contact_number')
                    ->required()
                    ->tel(),
                Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'suspended' => 'Suspended',
                        'revoked' => 'Revoked',
                    ])
                    ->default('active')
                    ->required(),
            ]);
    }

  public static function canAccess(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = \Illuminate\Support\Facades\Auth::user();

        return $user ? $user->isAdmin() : false;
    }
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('toda.name') 
                    ->label('TODA')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('first_name')->searchable(),
                TextColumn::make('last_name')->searchable(),
                TextColumn::make('license_number')->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'suspended' => 'warning',
                        'revoked' => 'danger',
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
               
             \Filament\Actions\Action::make('qr_code')
                    ->label('QR Code')
                    ->icon('heroicon-o-qr-code')
                    ->color('info')
                    ->modalHeading(fn ($record) => $record->first_name . ' ' . $record->last_name . ' - LGU ID')
                    ->modalContent(fn ($record) => new \Illuminate\Support\HtmlString(
                        '<div style="display: flex; justify-content: center; padding: 30px;">' .
                        \SimpleSoftwareIO\QrCode\Facades\QrCode::size(250)->generate('/verify/' . $record->qr_code_hash) .
                        '</div>'
                    ))
                    ->modalSubmitAction(false) 
                    ->modalCancelActionLabel('Close'),

                // 2. YOUR EXISTING EDIT BUTTON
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
            'index' => Pages\ListDrivers::route('/'),
            'create' => Pages\CreateDriver::route('/create'),
            'edit' => Pages\EditDriver::route('/{record}/edit'),
        ];
    }
}