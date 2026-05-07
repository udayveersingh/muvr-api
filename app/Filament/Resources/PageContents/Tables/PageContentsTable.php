<?php
// app/Filament/Resources/PageContents/Tables/PageContentsTable.php

namespace App\Filament\Resources\PageContents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PageContentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                // Type badge — color coded per page type
                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'home'     => 'success',
                        'category' => 'primary',
                        'city'     => 'warning',
                        'service'  => 'danger',
                        default    => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'home'     => '🏠 Home',
                        'category' => '📂 Category',
                        'city'     => '🏙️ City',
                        'service'  => '🔧 Service',
                        default    => ucfirst($state),
                    })
                    ->sortable(),

                TextColumn::make('category.name')
                    ->label('Category')
                    ->placeholder('—')
                    ->sortable(),

                TextColumn::make('city.name')
                    ->label('City')
                    ->placeholder('—')
                    ->sortable(),

                TextColumn::make('meta_title')
                    ->label('Page Title')
                    ->limit(50)
                    ->placeholder('Not set')
                    ->searchable(),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Page Type')
                    ->options([
                        'home'     => '🏠 Home',
                        'category' => '📂 Category',
                        'city'     => '🏙️ City',
                        'service'  => '🔧 Service',
                    ]),

                SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('type');
    }
}