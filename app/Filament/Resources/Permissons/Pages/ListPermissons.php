<?php

namespace App\Filament\Resources\Permissons\Pages;

use App\Filament\Resources\Permissons\PermissonResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPermissons extends ListRecords
{
    protected static string $resource = PermissonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
