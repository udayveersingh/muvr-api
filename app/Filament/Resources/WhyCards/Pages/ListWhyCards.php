<?php

namespace App\Filament\Resources\WhyCards\Pages;

use App\Filament\Resources\WhyCards\WhyCardResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWhyCards extends ListRecords
{
    protected static string $resource = WhyCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
