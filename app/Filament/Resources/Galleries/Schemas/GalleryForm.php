<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Foto')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Foto')
                            ->required()
                            ->maxLength(150),
                        TextInput::make('category')
                            ->label('Kategori')
                            ->required()
                            ->default('Kegiatan')
                            ->datalist([
                                'Akademik',
                                'Fasilitas',
                                'Kegiatan',
                                'Olahraga',
                                'Prestasi',
                                'Seni',
                            ])
                            ->maxLength(100),
                        DatePicker::make('taken_at')
                            ->label('Tanggal Kegiatan')
                            ->default(now()),
                        Toggle::make('is_published')
                            ->label('Tampilkan di Publik')
                            ->default(true)
                            ->inline(false),
                        FileUpload::make('image')
                            ->label('Foto')
                            ->image()
                            ->disk('public')
                            ->directory('images/gallery')
                            ->visibility('public')
                            ->maxSize(4096)
                            ->preserveFilenames()
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('image_alt')
                            ->label('Teks Alternatif (Alt)')
                            ->maxLength(255)
                            ->helperText('Opsional. Jika dikosongkan, otomatis menggunakan judul foto.')
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Keterangan')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ])
            ->columns(1);
    }
}
