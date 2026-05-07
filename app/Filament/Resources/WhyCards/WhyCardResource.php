<?php

namespace App\Filament\Resources\WhyCards;

use App\Filament\Resources\WhyCards\Pages\CreateWhyCard;
use App\Filament\Resources\WhyCards\Pages\EditWhyCard;
use App\Filament\Resources\WhyCards\Pages\ListWhyCards;
use App\Filament\Resources\WhyCards\Pages\ViewWhyCard;
use App\Filament\Resources\WhyCards\Schemas\WhyCardForm;
use App\Filament\Resources\WhyCards\Schemas\WhyCardInfolist;
use App\Filament\Resources\WhyCards\Tables\WhyCardsTable;
use App\Models\WhyCard;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class WhyCardResource extends Resource
{
    protected static ?string $model = WhyCard::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return WhyCardForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return WhyCardInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WhyCardsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWhyCards::route('/'),
            'create' => CreateWhyCard::route('/create'),
            'view' => ViewWhyCard::route('/{record}'),
            'edit' => EditWhyCard::route('/{record}/edit'),
        ];
    }
}
