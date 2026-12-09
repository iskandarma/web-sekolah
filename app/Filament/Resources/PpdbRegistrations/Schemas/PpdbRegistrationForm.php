<?php

namespace App\Filament\Resources\PpdbRegistrations\Schemas;

use App\Models\PpdbRegistration;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PpdbRegistrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Calon Siswa')
                    ->schema([
                        TextInput::make('registration_number')
                            ->label('Nomor Pendaftaran')
                            ->disabled()
                            ->dehydrated(false)
                            ->hiddenOn('create'),
                        TextInput::make('name')
                            ->label('Nama Calon Siswa')
                            ->required()
                            ->minLength(3)
                            ->maxLength(150),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(150)
                            ->unique(ignoreRecord: true)
                            ->validationMessages([
                                'unique' => 'Email ini sudah terdaftar pada PPDB.',
                            ]),
                        TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->required()
                            ->minLength(8)
                            ->maxLength(25)
                            ->regex('/^(?=(?:.*\d){8,15})[0-9+\-\s()]+$/')
                            ->validationMessages([
                                'regex' => 'Nomor telepon harus berisi 8–15 digit angka yang valid.',
                            ]),
                        TextInput::make('origin_school')
                            ->label('Asal Sekolah')
                            ->required()
                            ->minLength(3)
                            ->maxLength(150),
                        Textarea::make('message')
                            ->label('Catatan Calon Siswa')
                            ->rows(3)
                            ->maxLength(2000)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Verifikasi & Status Panitia')
                    ->schema([
                        Select::make('status')
                            ->label('Status Pendaftaran')
                            ->options(PpdbRegistration::statusLabels())
                            ->required()
                            ->default(PpdbRegistration::STATUS_PENDING)
                            ->native(false),
                        Textarea::make('admin_notes')
                            ->label('Catatan Panitia')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ])
            ->columns(1);
    }
}
