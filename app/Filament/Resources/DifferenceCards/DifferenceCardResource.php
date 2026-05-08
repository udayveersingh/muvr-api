<?php

namespace App\Filament\Resources\DifferenceCards;

use App\Filament\Resources\DifferenceCards\Pages\CreateDifferenceCard;
use App\Filament\Resources\DifferenceCards\Pages\EditDifferenceCard;
use App\Filament\Resources\DifferenceCards\Pages\ListDifferenceCards;
use App\Filament\Resources\DifferenceCards\Pages\ViewDifferenceCard;
use App\Filament\Resources\DifferenceCards\Schemas\DifferenceCardForm;
use App\Filament\Resources\DifferenceCards\Schemas\DifferenceCardInfolist;
use App\Filament\Resources\DifferenceCards\Tables\DifferenceCardsTable;
use App\Models\DifferenceCard;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DifferenceCardResource extends Resource
{
    protected static ?string $model = DifferenceCard::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsRightLeft;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return DifferenceCardForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DifferenceCardInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DifferenceCardsTable::configure($table);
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
            'index' => ListDifferenceCards::route('/'),
            'create' => CreateDifferenceCard::route('/create'),
            'view' => ViewDifferenceCard::route('/{record}'),
            'edit' => EditDifferenceCard::route('/{record}/edit'),
        ];
    }
}
