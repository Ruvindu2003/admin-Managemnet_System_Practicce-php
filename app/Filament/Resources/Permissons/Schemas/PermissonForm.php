<?php

namespace App\Filament\Resources\Permissons\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class PermissonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
           
            ->components([
                TextInput::make('name')
                    ->required()
                    ->unique(),

            ]);
    }
}
