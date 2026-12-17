<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Agenda')
                    ->schema([
                        TextInput::make('title')
                            ->label('Nama Kegiatan')
                            ->required()
                            ->maxLength(150)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug($state ?? '')) : null),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),
                        DatePicker::make('event_date')
                            ->label('Tanggal Kegiatan')
                            ->required()
                            ->default(now()),
                        TextInput::make('time_range')
                            ->label('Waktu')
                            ->placeholder('Contoh: 08.00 – 12.00 WIB')
                            ->maxLength(100),
                        TextInput::make('location')
                            ->label('Lokasi')
                            ->placeholder('Contoh: Aula Utama')
                            ->maxLength(150),
                        Toggle::make('is_published')
                            ->label('Tampilkan di Publik')
                            ->default(true)
                            ->inline(false),
                        Textarea::make('description')
                            ->label('Ringkasan Kegiatan')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Detail Lengkap')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ])
            ->columns(1);
    }
}
