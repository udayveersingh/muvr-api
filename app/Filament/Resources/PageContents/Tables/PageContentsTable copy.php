<?php

namespace App\Filament\Resources\PageContents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PageContentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('type')
                    ->searchable(),
                TextColumn::make('category.name')
                    ->searchable(),
                TextColumn::make('city.name')
                    ->searchable(),
                TextColumn::make('service.name')
                    ->searchable(),
                TextColumn::make('hero_heading')
                    ->searchable(),
                TextColumn::make('hero_sub')
                    ->searchable(),
                TextColumn::make('meta_title')
                    ->searchable(),
                TextColumn::make('services_heading')
                    ->searchable(),
                TextColumn::make('services_sub')
                    ->searchable(),
                TextColumn::make('pricing_heading')
                    ->searchable(),
                TextColumn::make('pricing_sub')
                    ->searchable(),
                TextColumn::make('why_heading')
                    ->searchable(),
                TextColumn::make('why_sub')
                    ->searchable(),
                TextColumn::make('cta_heading')
                    ->searchable(),
                TextColumn::make('cta_sub')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
