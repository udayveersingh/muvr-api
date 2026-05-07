<?php

namespace App\Filament\Resources\PageContents\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PageContentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('type'),
                TextEntry::make('category.name')
                    ->label('Category')
                    ->placeholder('-'),
                TextEntry::make('city.name')
                    ->label('City')
                    ->placeholder('-'),
                TextEntry::make('service.name')
                    ->label('Service')
                    ->placeholder('-'),
                TextEntry::make('hero_heading')
                    ->placeholder('-'),
                TextEntry::make('hero_sub')
                    ->placeholder('-'),
                TextEntry::make('meta_title')
                    ->placeholder('-'),
                TextEntry::make('meta_desc')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('intro_paragraph')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('services_heading')
                    ->placeholder('-'),
                TextEntry::make('services_sub')
                    ->placeholder('-'),
                TextEntry::make('pricing_heading')
                    ->placeholder('-'),
                TextEntry::make('pricing_sub')
                    ->placeholder('-'),
                TextEntry::make('pricing_note')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('why_heading')
                    ->placeholder('-'),
                TextEntry::make('why_sub')
                    ->placeholder('-'),
                TextEntry::make('cta_heading')
                    ->placeholder('-'),
                TextEntry::make('cta_sub')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
