<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Sekolah')
                    ->schema([
                        TextInput::make('school_name')
                            ->required(),
                        TextInput::make('slogan'),
                        FileUpload::make('logo')
                            ->image()
                            ->disk('public')
                            ->directory('images/logo')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->preserveFilenames(),
                        FileUpload::make('favicon')
                            ->image()
                            ->disk('public')
                            ->directory('images/favicon')
                            ->visibility('public')
                            ->acceptedFileTypes([
                                'image/x-icon',
                                'image/png',
                                'image/svg+xml',
                            ]),
                    ])
                    ->columns(2)
                    ->collapsible(),
                Section::make('Gambar Hero')
                    ->schema([
                        FileUpload::make('hero_image')
                            ->image()
                            ->disk('public')
                            ->directory('images/hero')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->preserveFilenames(),
                    ])
                    ->collapsible(),
                Section::make('Kepala Sekolah')
                    ->schema([
                        TextInput::make('principal_name'),
                        TextInput::make('principal_position'),
                        FileUpload::make('principal_photo')
                            ->image()
                            ->disk('public')
                            ->directory('images/principle')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->preserveFilenames(),
                        RichEditor::make('principal_message')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->collapsible(),
                Section::make('Visi, Misi, dan Nilai Sekolah')
                    ->schema([
                        RichEditor::make('vision')
                            ->columnSpanFull(),
                        RichEditor::make('mission')
                            ->columnSpanFull(),
                        RichEditor::make('school_values')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
                Section::make('Kontak dan Media Sosial')
                    ->schema([
                        Textarea::make('address')
                            ->label('Alamat Sekolah')
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->tel(),
                        TextInput::make('email')
                            ->label('Alamat Email')
                            ->email(),
                        Textarea::make('maps')
                            ->label('Google Maps (Embed / Link)')
                            ->rows(3)
                            ->placeholder('Tempel kode <iframe> dari Google Maps atau URL embed/tautan Google Maps')
                            ->helperText('Untuk menampilkan peta langsung di halaman Kontak, gunakan URL atau kode <iframe> "Sematkan peta" dari Google Maps.')
                            ->columnSpanFull(),
                        TextInput::make('facebook')
                            ->label('Facebook')
                            ->placeholder('https://facebook.com/namasekolah'),
                        TextInput::make('instagram')
                            ->label('Instagram')
                            ->placeholder('https://instagram.com/namasekolah'),
                        TextInput::make('youtube')
                            ->label('YouTube')
                            ->placeholder('https://youtube.com/@namasekolah'),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ])
            ->columns(1);
    }
}
