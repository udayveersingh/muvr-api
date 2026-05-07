<?php

namespace App\Filament\Resources\TrustStats\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TrustStatForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('value')
                    ->required(),
                TextInput::make('label')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
