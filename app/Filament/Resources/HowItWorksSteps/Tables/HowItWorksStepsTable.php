<?php
// app/Filament/Resources/HowItWorksSteps/Tables/HowItWorksStepsTable.php

namespace App\Filament\Resources\HowItWorksSteps\Tables;

use App\Models\PageContent;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class HowItWorksStepsTable
{
    public static function configure(Table $table): Table
    {
       return $table
            ->columns([
 
                // Use ->state() to pull value directly from record
                // This works even without eager loading on the list query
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
 
                TextColumn::make('step_number')
                    ->label('Step #')
                    ->sortable()
                    ->alignCenter(),
 
                TextColumn::make('title')
                    ->label('Step Title')
                    ->searchable(),
 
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