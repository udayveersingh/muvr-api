<?php

namespace App\Filament\Resources\WhyCards\Pages;

use App\Filament\Resources\WhyCards\WhyCardResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewWhyCard extends ViewRecord
{
    protected static string $resource = WhyCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
