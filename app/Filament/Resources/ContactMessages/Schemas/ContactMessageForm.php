<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use App\Models\ContactMessage;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Pengirim & Pesan')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->minLength(3)
                            ->maxLength(150),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(150),
                        TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->minLength(8)
                            ->maxLength(25)
                            ->regex('/^(?=(?:.*\d){8,15})[0-9+\-\s()]+$/')
                            ->validationMessages([
                                'regex' => 'Nomor telepon harus berisi 8–15 digit angka yang valid.',
                            ]),
                        Textarea::make('message')
                            ->label('Isi Pesan')
                            ->required()
                            ->minLength(10)
                            ->maxLength(2000)
                            ->rows(5)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Status & Tindak Lanjut')
                    ->schema([
                        Select::make('status')
                            ->label('Status Pesan')
                            ->options(ContactMessage::statusLabels())
                            ->required()
                            ->default(ContactMessage::STATUS_UNREAD)
                            ->native(false),
                        DateTimePicker::make('read_at')
                            ->label('Waktu Dibaca')
                            ->hiddenOn('create'),
                        Textarea::make('admin_notes')
                            ->label('Catatan Admin')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ])
            ->columns(1);
    }
}
