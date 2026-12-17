<?php

namespace App\Filament\Resources\AcademicPrograms;

use App\Filament\Resources\AcademicPrograms\Pages\CreateAcademicProgram;
use App\Filament\Resources\AcademicPrograms\Pages\EditAcademicProgram;
use App\Filament\Resources\AcademicPrograms\Pages\ListAcademicPrograms;
use App\Filament\Resources\AcademicPrograms\Schemas\AcademicProgramForm;
use App\Filament\Resources\AcademicPrograms\Tables\AcademicProgramsTable;
use App\Models\AcademicProgram;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AcademicProgramResource extends Resource
{
    protected static ?string $model = AcademicProgram::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $navigationLabel = 'Program Akademik';

    protected static ?string $modelLabel = 'Program Akademik';

    protected static ?string $pluralModelLabel = 'Program Akademik';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AcademicProgramForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicProgramsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAcademicPrograms::route('/'),
            'create' => CreateAcademicProgram::route('/create'),
            'edit' => EditAcademicProgram::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
