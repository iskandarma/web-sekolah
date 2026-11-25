<?php

namespace App\Filament\Resources\Settings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class SettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('school_name')
                    ->searchable(),
                TextColumn::make('slogan')
                    ->searchable(),
                TextColumn::make('principal_name')
                    ->searchable(),
                TextColumn::make('principal_position')
                    ->searchable(),
                ImageColumn::make('principal_photo')
                    ->disk('public'),
                TextColumn::make('principal_message')
                    ->limit(50)
                    ->searchable(),
                ImageColumn::make('logo')
                    ->disk('public'),
                ImageColumn::make('favicon')
                    ->disk('public'),
                ImageColumn::make('hero_image')
                    ->disk('public'),
                TextColumn::make('vision')
                    ->limit(50)
                    ->searchable(),
                TextColumn::make('mission')
                    ->limit(50)
                    ->searchable(),
                TextColumn::make('school_values')
                    ->limit(50)
                    ->searchable(),
                TextColumn::make('phone')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('facebook')
                    ->searchable(),
                TextColumn::make('instagram')
                    ->searchable(),
                TextColumn::make('youtube')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
