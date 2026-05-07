<?php
// app/Filament/Resources/DifferenceCards/Tables/DifferenceCardsTable.php

namespace App\Filament\Resources\DifferenceCards\Tables;

use App\Models\PageContent;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DifferenceCardsTable
{
    public static function configure(Table $table): Table
    {
         return $table
            ->columns([
 
                // Use ->state() to pull value directly from record
                TextColumn::make('page')
                    ->label('Page')
                    ->state(function ($record) {
                        $pc = $record->pageContent;
                        if (! $pc) return '—';
                        return match ($pc->type) {
                            'home'     => '🏠 Home Page',
                            'category' => '📂 ' . ($pc->category?->name ?? 'Category'),
                            'city'     => '🏙️ ' . ($pc->category?->name ?? '') . ' — ' . ($pc->city?->name ?? ''),
                            default    => ucfirst($pc->type),
                        };
                    })
                    ->searchable(false)
                    ->sortable(false),
 
                TextColumn::make('title')
                    ->label('Card Title')
                    ->searchable()
                    ->limit(50),
 
                TextColumn::make('description')
                    ->label('Description')
                    ->limit(60)
                    ->color('gray'),
 
                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable()
                    ->alignCenter(),
            ])
            ->filters([
                SelectFilter::make('page_content_id')
                    ->label('Filter by Page')
                    ->options(function () {
                        return PageContent::with(['category', 'city'])
                            ->get()
                            ->mapWithKeys(fn ($pc) => [
                                $pc->id => match ($pc->type) {
                                    'home'     => '🏠 Home Page',
                                    'category' => '📂 ' . ($pc->category?->name ?? 'Category'),
                                    'city'     => '🏙️ ' . ($pc->category?->name ?? '') . ' — ' . ($pc->city?->name ?? ''),
                                    default    => ucfirst($pc->type),
                                }
                            ]);
                    }),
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
            ->defaultSort('sort_order');
    }
}