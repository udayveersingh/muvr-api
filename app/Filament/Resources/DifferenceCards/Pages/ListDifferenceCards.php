<?php

namespace App\Filament\Resources\DifferenceCards\Pages;

use App\Filament\Resources\DifferenceCards\DifferenceCardResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDifferenceCards extends ListRecords
{
    protected static string $resource = DifferenceCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
