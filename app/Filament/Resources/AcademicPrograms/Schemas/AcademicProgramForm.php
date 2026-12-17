<?php

namespace App\Filament\Resources\AcademicPrograms\Schemas;

use App\Models\AcademicProgram;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class AcademicProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Program Akademik')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Program / Peminatan')
                            ->required()
                            ->maxLength(150)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug($state ?? '')) : null),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),
                        TextInput::make('category')
                            ->label('Kategori')
                            ->required()
                            ->default('Peminatan')
                            ->datalist([
                                'Peminatan',
                                'Program Unggulan',
                                'Kurikulum',
                                'Ekstrakurikuler',
                            ])
                            ->maxLength(100),
                        Select::make('icon')
                            ->label('Ikon')
                            ->options(AcademicProgram::iconOptions())
                            ->required()
                            ->default('book')
                            ->native(false),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                        Toggle::make('is_published')
                            ->label('Tampilkan di Publik')
                            ->default(true)
                            ->inline(false),
                        Textarea::make('description')
                            ->label('Ringkasan Program')
                            ->required()
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Detail Kurikulum & Program')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ])
            ->columns(1);
    }
}
