<?php

namespace App\Filament\Resources\Achievements\Schemas;

use App\Models\Achievement;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class AchievementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Prestasi')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Prestasi / Penghargaan')
                            ->required()
                            ->maxLength(200)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug($state ?? '')) : null),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),
                        TextInput::make('student_name')
                            ->label('Nama Siswa / Tim')
                            ->required()
                            ->maxLength(150),
                        Select::make('level')
                            ->label('Tingkat')
                            ->options(Achievement::levelOptions())
                            ->required()
                            ->default('Nasional')
                            ->native(false),
                        TextInput::make('category')
                            ->label('Bidang / Kategori')
                            ->required()
                            ->default('Akademik')
                            ->datalist([
                                'Akademik',
                                'Olahraga',
                                'Seni & Budaya',
                                'Teknologi',
                                'Lingkungan',
                                'Keagamaan',
                            ])
                            ->maxLength(100),
                        TextInput::make('year')
                            ->label('Tahun')
                            ->numeric()
                            ->required()
                            ->minValue(1990)
                            ->maxValue(2100)
                            ->default((int) now()->format('Y')),
                        TextInput::make('organizer')
                            ->label('Penyelenggara')
                            ->maxLength(150),
                        Toggle::make('is_published')
                            ->label('Tampilkan di Publik')
                            ->default(true)
                            ->inline(false),
                        FileUpload::make('image')
                            ->label('Foto / Sertifikat (Opsional)')
                            ->image()
                            ->disk('public')
                            ->directory('images/achievements')
                            ->visibility('public')
                            ->maxSize(4096)
                            ->preserveFilenames()
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Keterangan Tambahan')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ])
            ->columns(1);
    }
}
