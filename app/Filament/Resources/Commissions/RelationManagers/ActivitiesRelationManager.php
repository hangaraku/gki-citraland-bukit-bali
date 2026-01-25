<?php

namespace App\Filament\Resources\Commissions\RelationManagers;

use App\Models\CommissionActivity;
use App\Models\CommissionBoard;
use App\Models\CommissionBoardMember;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ActivitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'activities';

    protected static ?string $title = 'Aktivitas';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Aktivitas')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Aktivitas')
                            ->required()
                            ->maxLength(255),

                        Select::make('type')
                            ->label('Tipe Aktivitas')
                            ->required()
                            ->options(CommissionActivity::TYPES),

                        Select::make('commission_board_id')
                            ->label('Kepengurusan')
                            ->options(function () {
                                $commissionId = $this->getOwnerRecord()?->id;
                                if (! $commissionId) {
                                    return [];
                                }

                                return CommissionBoard::where('commission_id', $commissionId)
                                    ->orderByDesc('created_at')
                                    ->get()
                                    ->mapWithKeys(fn ($board) => [
                                        $board->id => $board->start_date?->format('d M Y').' - '.($board->end_date?->format('d M Y') ?? 'Sekarang').($board->is_active ? ' (Aktif)' : ''),
                                    ]);
                            })
                            ->default(function () {
                                $commissionId = $this->getOwnerRecord()?->id;
                                if (! $commissionId) {
                                    return null;
                                }

                                return CommissionBoard::where('commission_id', $commissionId)
                                    ->orderByDesc('created_at')
                                    ->first()?->id;
                            })
                            ->searchable()
                            ->preload()
                            ->live(),

                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Jadwal')
                    ->columnSpanFull()
                    ->schema([
                        DatePicker::make('activity_date')
                            ->label('Tanggal Aktivitas')
                            ->required(),

                        DatePicker::make('next_meeting_date')
                            ->label('Tanggal Rapat Berikutnya'),
                    ])
                    ->columns(2),

                Section::make('Catatan')
                    ->columnSpanFull()
                    ->schema([
                        Textarea::make('minutes')
                            ->label('Notulen')
                            ->rows(4),

                        Textarea::make('action_plan')
                            ->label('Rencana Aksi')
                            ->rows(4),
                    ])
                    ->columns(2),

                Section::make('Absensi Anggota')
                    ->columnSpanFull()
                    ->schema([
                        CheckboxList::make('member_attendances')
                            ->label('Anggota Hadir')
                            ->options(function (Get $get) {
                                $boardId = $get('commission_board_id');
                                if (! $boardId) {
                                    return [];
                                }

                                return CommissionBoardMember::query()
                                    ->where('commission_board_id', $boardId)
                                    ->with('congregation')
                                    ->get()
                                    ->mapWithKeys(fn ($member) => [
                                        $member->id => ($member->congregation?->id_card_name ?? $member->congregation?->name ?? $member->congregation?->birth_certificate_name ?? 'ID: '.$member->congregation_id).' ('.CommissionBoardMember::ROLES[$member->role].')',
                                    ]);
                            })
                            ->columns(2)
                            ->bulkToggleable()
                            ->dehydrated(false),
                    ])
                    ->visible(fn (Get $get) => filled($get('commission_board_id'))),

                Section::make('Peserta Lainnya')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('other_attendances')
                            ->label('Peserta Lainnya (Bukan Anggota)')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama')
                                    ->required(),

                                Toggle::make('is_present')
                                    ->label('Hadir')
                                    ->default(true),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->addActionLabel('Tambah Peserta Lain')
                            ->collapsible()
                            ->dehydrated(false),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => CommissionActivity::TYPES[$state] ?? $state)
                    ->colors([
                        'primary' => CommissionActivity::TYPE_RAPAT,
                        'success' => CommissionActivity::TYPE_GLADI_KOTOR,
                        'warning' => CommissionActivity::TYPE_GLADI_BERSIH,
                        'info' => CommissionActivity::TYPE_SOSIALISASI,
                    ]),

                TextColumn::make('activity_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('commissionBoard.start_date')
                    ->label('Kepengurusan')
                    ->date('d M Y')
                    ->placeholder('-'),
            ])
            ->defaultSort('activity_date', 'desc')
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipe')
                    ->options(CommissionActivity::TYPES),

                SelectFilter::make('commission_board_id')
                    ->label('Kepengurusan')
                    ->options(function () {
                        $commissionId = $this->getOwnerRecord()?->id;
                        if (! $commissionId) {
                            return [];
                        }

                        return CommissionBoard::where('commission_id', $commissionId)
                            ->orderByDesc('created_at')
                            ->get()
                            ->mapWithKeys(fn ($board) => [
                                $board->id => $board->start_date?->format('d M Y').' - '.($board->end_date?->format('d M Y') ?? 'Sekarang'),
                            ]);
                    }),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Aktivitas'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
