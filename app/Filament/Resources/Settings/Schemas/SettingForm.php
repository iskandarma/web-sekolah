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
                            ->columnSpanFull(),
                        TextInput::make('phone')
                            ->tel(),
                        TextInput::make('email')
                            ->label('Email address')
                            ->email(),
                        Textarea::make('maps')
                            ->columnSpanFull(),
                        TextInput::make('facebook'),
                        TextInput::make('instagram'),
                        TextInput::make('youtube'),
                    ])
                    ->columns(2)
                    ->collapsible(),
                Section::make('Gambar Hero')
                    ->schema([
                        FileUpload::make('hero_image')
                            ->image(),
                    ]),
            ])
            ->columns(1);
        //     Textarea::make('address')
        //         ->columnSpanFull(),
        //     TextInput::make('phone')
        //         ->tel(),
        //     TextInput::make('email')
        //         ->label('Email address')
        //         ->email(),
        //     Textarea::make('maps')
        //         ->columnSpanFull(),
        //     TextInput::make('facebook'),
        //     TextInput::make('instagram'),
        //     TextInput::make('youtube'),
        // ]);
    }
}
