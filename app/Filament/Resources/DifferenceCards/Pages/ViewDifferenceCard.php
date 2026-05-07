<?php

namespace App\Filament\Resources\DifferenceCards\Pages;

use App\Filament\Resources\DifferenceCards\DifferenceCardResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewDifferenceCard extends ViewRecord
{
    protected static string $resource = DifferenceCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
