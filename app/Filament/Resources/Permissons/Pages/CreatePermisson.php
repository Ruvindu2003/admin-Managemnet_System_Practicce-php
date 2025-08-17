<?php

namespace App\Filament\Resources\Permissons\Pages;

use App\Filament\Resources\Permissons\PermissonResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePermisson extends CreateRecord
{
    protected static string $resource = PermissonResource::class;
    protected function getRedirectUrl(): string
{
    return $this->getResource()::getUrl('index');
}
}
