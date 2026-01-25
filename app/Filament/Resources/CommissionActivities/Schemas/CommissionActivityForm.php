<?php

namespace App\Filament\Resources\CommissionActivities\Schemas;

use App\Models\CommissionActivity;
use App\Models\CommissionBoardMember;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class CommissionActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Aktivitas')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('commission_board_id')
                            ->label('Kepengurusan Komisi')
                            ->relationship(
                                name: 'commissionBoard',
                                titleAttribute: 'id',
                                modifyQueryUsing: fn ($query) => $query->with('commission')->where('is_active', true)
                            )
                            ->getOptionLabelFromRecordUsing(fn ($record) => ($record->commission?->name ?? 'Unknown').' ('.$record->start_year.'-'.($record->end_year ?? 'sekarang').')')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live(),

                        Select::make('type')
                            ->label('Tipe Aktivitas')
                            ->options(CommissionActivity::TYPES)
                            ->required(),

                        TextInput::make('title')
                            ->label('Judul Aktivitas')
                            ->maxLength(255)
                            ->columnSpanFull(),

                        DatePicker::make('activity_date')
                            ->label('Tanggal Aktivitas')
                            ->required()
                            ->displayFormat('d/m/Y')
                            ->default(now()),

                        DatePicker::make('next_meeting_date')
                            ->label('Pertemuan Berikutnya')
                            ->displayFormat('d/m/Y'),
                    ])
                    ->columns(2),

                Section::make('Notulen & Rencana')
                    ->columnSpanFull()
                    ->schema([
                        RichEditor::make('minutes')
                            ->label('Notulen')
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'bulletList',
                                'orderedList',
                                'h2',
                                'h3',
                                'blockquote',
                                'link',
                                'redo',
                                'undo',
                            ]),

                        RichEditor::make('action_plan')
                            ->label('Rencana Tindak Lanjut')
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'bulletList',
                                'orderedList',
                                'h2',
                                'h3',
                                'blockquote',
                                'link',
                                'redo',
                                'undo',
                            ]),
                    ]),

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
                                TextInput::make('other_attendee_name')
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
}
