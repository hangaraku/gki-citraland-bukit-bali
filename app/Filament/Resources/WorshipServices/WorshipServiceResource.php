<?php

namespace App\Filament\Resources\WorshipServices;

use App\Filament\Resources\WorshipServices\Pages\CreateWorshipService;
use App\Filament\Resources\WorshipServices\Pages\EditWorshipService;
use App\Filament\Resources\WorshipServices\Pages\ListWorshipServices;
use App\Models\WorshipService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WorshipServiceResource extends Resource
{
    protected static ?string $model = WorshipService::class;

    protected static ?string $navigationLabel = 'Ibadah';

    protected static ?string $modelLabel = 'Ibadah';

    protected static ?string $pluralModelLabel = 'Ibadah';

    protected static string|\UnitEnum|null $navigationGroup = null;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMusicalNote;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),

                Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(3),

                Select::make('day_of_week')
                    ->label('Hari Ibadah')
                    ->options([
                        'Monday' => 'Senin',
                        'Tuesday' => 'Selasa',
                        'Wednesday' => 'Rabu',
                        'Thursday' => 'Kamis',
                        'Friday' => 'Jumat',
                        'Saturday' => 'Sabtu',
                        'Sunday' => 'Minggu',
                    ])
                    ->native(false),

                TimePicker::make('default_time')
                    ->label('Jam Ibadah')
                    ->seconds(false)
                    ->displayFormat('H:i'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('day_of_week')
                    ->label('Hari')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'Monday' => 'Senin',
                        'Tuesday' => 'Selasa',
                        'Wednesday' => 'Rabu',
                        'Thursday' => 'Kamis',
                        'Friday' => 'Jumat',
                        'Saturday' => 'Sabtu',
                        'Sunday' => 'Minggu',
                        default => '-',
                    })
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('default_time')
                    ->label('Jam')
                    ->time('H:i')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('sessions_count')
                    ->label('Jumlah Sesi')
                    ->counts('sessions')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('qr_code')
                    ->label('Kode QR')
                    ->searchable()
                    ->copyable()
                    ->badge()
                    ->color('info')
                    ->action(
                        Action::make('viewQr')
                            ->label('Lihat QR')
                            ->icon('heroicon-o-qr-code')
                            ->modalHeading(fn ($record) => 'Kode QR: ' . $record->qr_code)
                            ->modalContent(fn ($record) => view('filament.components.qr-code', ['qrCode' => $record->qr_code]))
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel('Tutup')
                    ),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('openQr')
                    ->label('Buka QR')
                    ->icon('heroicon-o-qr-code')
                    ->color('info')
                    ->url(fn ($record) => $record->qr_code ? route('worship.scan', ['qr_code' => $record->qr_code]) : null)
                    ->openUrlInNewTab()
                    ->visible(fn ($record) => !empty($record->qr_code)),    
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('name')
            ->recordUrl(fn ($record) => EditWorshipService::getUrl(['record' => $record]))
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\SessionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWorshipServices::route('/'),
            'create' => CreateWorshipService::route('/create'),
            'edit' => EditWorshipService::route('/{record}/edit'),
        ];
    }
}
