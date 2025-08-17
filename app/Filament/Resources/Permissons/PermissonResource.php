<?php

namespace App\Filament\Resources\Permissons;

use App\Filament\Resources\Permissons\Pages\CreatePermisson;
use App\Filament\Resources\Permissons\Pages\EditPermisson;
use App\Filament\Resources\Permissons\Pages\ListPermissons;
use App\Filament\Resources\Permissons\Schemas\PermissonForm;
use App\Filament\Resources\Permissons\Tables\PermissonsTable;
use App\Models\Permisson;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PermissonResource extends Resource
{
    protected static ?string $model = Permisson::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'ok';

    public static function form(Schema $schema): Schema
    {
        return PermissonForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PermissonsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPermissons::route('/'),
            'create' => CreatePermisson::route('/create'),
            'edit' => EditPermisson::route('/{record}/edit'),
        ];
    }
}
