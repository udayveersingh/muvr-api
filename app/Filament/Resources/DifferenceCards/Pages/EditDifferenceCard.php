<?php

namespace App\Filament\Resources\DifferenceCards\Pages;

use App\Filament\Resources\DifferenceCards\DifferenceCardResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditDifferenceCard extends EditRecord
{
    protected static string $resource = DifferenceCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
