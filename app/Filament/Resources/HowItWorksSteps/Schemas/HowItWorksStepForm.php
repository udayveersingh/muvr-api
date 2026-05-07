<?php
// app/Filament/Resources/HowItWorksSteps/Schemas/HowItWorksStepForm.php

namespace App\Filament\Resources\HowItWorksSteps\Schemas;

use App\Models\PageContent;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HowItWorksStepForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            // Page selector — readable label instead of raw ID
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
                ->helperText('Which page do these steps belong to?'),

            // Step number — shown in the circle
            TextInput::make('step_number')
                ->label('Step Number')
                ->numeric()
                ->required()
                ->minValue(1)
                ->maxValue(10)
                ->helperText('The number shown in the circle (1, 2, 3)'),

            // Step title
            TextInput::make('title')
                ->label('Step Title')
                ->placeholder('e.g. Get Your Quote')
                ->required()
                ->maxLength(100),

            // Step description
            Textarea::make('description')
                ->label('Step Description')
                ->placeholder('e.g. Tell us your pickup and drop-off locations...')
                ->required()
                ->rows(3)
                ->columnSpanFull(),

            // Sort order — should match step number
            TextInput::make('sort_order')
                ->label('Sort Order')
                ->numeric()
                ->default(0)
                ->helperText('Should match the step number. Lower = shown first.'),
        ]);
    }
}