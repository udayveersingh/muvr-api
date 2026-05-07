<?php
// app/Filament/Resources/DifferenceCards/Schemas/DifferenceCardForm.php
// Replace the contents of this file with the code below

namespace App\Filament\Resources\DifferenceCards\Schemas;

use App\Models\PageContent;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DifferenceCardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            // Page selector — shows readable label instead of raw ID
            Select::make('page_content_id')
                ->label('Page')
                ->options(function () {
                    return PageContent::with(['category', 'city'])
                        ->get()
                        ->mapWithKeys(function ($pc) {
                            $label = match ($pc->type) {
                                'home'     => '🏠 Home Page',
                                'category' => '📂 ' . ($pc->category?->name ?? 'Category') . ' Page',
                                'city'     => '🏙️ ' . ($pc->category?->name ?? '') . ' — ' . ($pc->city?->name ?? 'City'),
                                'service'  => '🔧 Service Page',
                                default    => ucfirst($pc->type) . ' #' . $pc->id,
                            };
                            return [$pc->id => $label];
                        });
                })
                ->searchable()
                ->required()
                ->helperText('Which page does this card belong to?'),

            // Card title
            TextInput::make('title')
                ->label('Card Title')
                ->placeholder('e.g. Book in 60 Seconds')
                ->required()
                ->maxLength(100),

            // Card description
            Textarea::make('description')
                ->label('Card Description')
                ->placeholder('e.g. Get a flat-rate price instantly. No quotes, no waiting...')
                ->required()
                ->rows(3)
                ->columnSpanFull(),

            // Sort order
            TextInput::make('sort_order')
                ->label('Sort Order')
                ->numeric()
                ->default(0)
                ->helperText('Lower number = shown first. 0, 1, 2, 3...'),
        ]);
    }
}