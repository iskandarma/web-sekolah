<?php

namespace App\Filament\Resources\Achievements\Tables;

use App\Models\Achievement;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class AchievementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Foto')
                    ->disk('public'),
                TextColumn::make('title')
                    ->label('Judul Prestasi')
                    ->searchable()
                    ->sortable()
                    ->limit(45),
                TextColumn::make('student_name')
                    ->label('Siswa / Tim')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('level')
                    ->label('Tingkat')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Internasional' => 'success',
                        'Nasional' => 'warning',
                        'Provinsi' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('category')
                    ->label('Bidang')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('year')
                    ->label('Tahun')
                    ->sortable(),
                IconColumn::make('is_published')
                    ->label('Publik')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('year', 'desc')
            ->filters([
                SelectFilter::make('level')
                    ->label('Tingkat')
                    ->options(Achievement::levelOptions()),
                SelectFilter::make('year')
                    ->label('Tahun')
                    ->options(fn (): array => Achievement::query()
                        ->distinct()
                        ->orderByDesc('year')
                        ->pluck('year', 'year')
                        ->mapWithKeys(fn ($year) => [(string) $year => (string) $year])
                        ->all()),
                TernaryFilter::make('is_published')
                    ->label('Status Publikasi'),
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
