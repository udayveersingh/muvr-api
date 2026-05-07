<?php

namespace App\Filament\Resources\WhyCards\Pages;

use App\Filament\Resources\WhyCards\WhyCardResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditWhyCard extends EditRecord
{
    protected static string $resource = WhyCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
