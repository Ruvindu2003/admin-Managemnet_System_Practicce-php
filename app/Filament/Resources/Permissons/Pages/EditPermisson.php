<?php

namespace App\Filament\Resources\Permissons\Pages;

use App\Filament\Resources\Permissons\PermissonResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPermisson extends EditRecord
{
    protected static string $resource = PermissonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
