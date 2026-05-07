<?php

namespace App\Filament\Resources\PageContents\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PageContentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('type')
                    ->required(),
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->default(null),
                Select::make('city_id')
                    ->relationship('city', 'name')
                    ->default(null),
                Select::make('service_id')
                    ->relationship('service', 'name')
                    ->default(null),
                TextInput::make('hero_heading')
                    ->default(null),
                TextInput::make('hero_sub')
                    ->default(null),
                TextInput::make('meta_title')
                    ->default(null),
                Textarea::make('meta_desc')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('intro_paragraph')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('services_heading')
                    ->default(null),
                TextInput::make('services_sub')
                    ->default(null),
                TextInput::make('pricing_heading')
                    ->default(null),
                TextInput::make('pricing_sub')
                    ->default(null),
                Textarea::make('pricing_note')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('why_heading')
                    ->default(null),
                TextInput::make('why_sub')
                    ->default(null),
                TextInput::make('cta_heading')
                    ->default(null),
                TextInput::make('cta_sub')
                    ->default(null),
            ]);
    }
}
