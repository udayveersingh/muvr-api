<?php
// app/Filament/Resources/PageContents/Schemas/PageContentForm.php

namespace App\Filament\Resources\PageContents\Schemas;

use App\Models\Category;
use App\Models\City;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Schema;

class PageContentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            // ── Page Identity ─────────────────────────────────────────────
            Section::make('Page Identity')
                ->description('Which page does this content belong to?')
                ->schema([
                    Select::make('type')
                        ->options([
                            'home'     => '🏠 Home Page',
                            'category' => '📂 Category Page (Moving / Delivery / Junk Removal)',
                            'city'     => '🏙️ City Page (e.g. Los Angeles Moving)',
                            'service'  => '🔧 Service Page',
                        ])
                        ->required()
                        ->live()
                        ->columnSpanFull(),

                    Select::make('category_id')
                        ->label('Category')
                        ->options(fn () => Category::orderBy('name')->pluck('name', 'id'))
                        ->searchable()
                        ->visible(fn (Get $get) => in_array($get('type'), ['category', 'city', 'service'])),

                    Select::make('city_id')
                        ->label('City')
                        ->options(fn () => City::orderBy('name')->pluck('name', 'id'))
                        ->searchable()
                        ->visible(fn (Get $get) => $get('type') === 'city'),
                ])
                ->columns(2),

            // ── SEO ───────────────────────────────────────────────────────
            Section::make('SEO Meta Tags')
                ->description('What Google sees for this page')
                ->collapsible()
                ->schema([
                    TextInput::make('meta_title')
                        ->label('Page Title (browser tab + Google)')
                        ->placeholder('e.g. Book Movers in Los Angeles | 60-Second Booking')
                        ->maxLength(70)
                        ->helperText('Keep under 60 characters for best SEO')
                        ->columnSpanFull(),

                    Textarea::make('meta_desc')
                        ->label('Meta Description (shown in Google results)')
                        ->placeholder('e.g. Book insured Los Angeles movers in 60 seconds...')
                        ->rows(3)
                        ->maxLength(160)
                        ->helperText('Keep under 155 characters')
                        ->columnSpanFull(),

                    Textarea::make('intro_paragraph')
                        ->label('SEO Intro Paragraph (shown below hero / trust bar)')
                        ->placeholder('Keyword-rich paragraph shown on the page for SEO...')
                        ->rows(4)
                        ->columnSpanFull(),
                ]),

            // ── Hero ──────────────────────────────────────────────────────
            Section::make('Hero Section')
                ->description('The top banner with the booking widget')
                ->collapsible()
                ->schema([
                    TextInput::make('hero_badge')
                        ->label('Badge text (small pill above heading)')
                        ->placeholder('⚡ Same-day available'),

                    TextInput::make('hero_heading')
                        ->label('Main Heading (H1)')
                        ->placeholder('Moving, Delivery & Junk Removal in 60 Seconds')
                        ->columnSpanFull(),

                    Textarea::make('hero_sub')
                        ->label('Subtitle / Description')
                        ->placeholder('Book vetted, insured pros in 1,000+ cities...')
                        ->rows(2)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            // ── What We Handle ────────────────────────────────────────────
            Section::make('"What We Handle" Section')
                ->description('The 3 category cards section on home page')
                ->collapsible()
                ->schema([
                    TextInput::make('handle_heading')
                        ->label('Section Heading')
                        ->placeholder('What we handle.'),

                    TextInput::make('services_heading')
                        ->label('Services Grid Heading (category pages)')
                        ->placeholder('Every Type of Move, Handled'),

                    Textarea::make('services_sub')
                        ->label('Services Grid Subtitle')
                        ->rows(2)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            // ── How It Works ──────────────────────────────────────────────
            Section::make('"How It Works" Section')
                ->description('The 3-step process section')
                ->collapsible()
                ->schema([
                    TextInput::make('hiw_heading')
                        ->label('Section Heading')
                        ->placeholder('Booked. Matched. Done.'),

                    TextInput::make('hiw_sub')
                        ->label('Section Subtitle')
                        ->placeholder('How to Book in 60 Seconds'),

                    TextInput::make('hiw_cta_label')
                        ->label('CTA Button Label')
                        ->placeholder('Book Now'),

                    Repeater::make('howItWorksSteps')
                        ->label('Steps')
                        ->relationship()
                        ->schema([
                            TextInput::make('step_number')
                                ->label('Step #')
                                ->numeric()
                                ->required()
                                ->columnSpan(1),
                            TextInput::make('title')
                                ->label('Step Title')
                                ->required()
                                ->columnSpan(2),
                            Textarea::make('description')
                                ->label('Step Description')
                                ->rows(2)
                                ->required()
                                ->columnSpanFull(),
                            Hidden::make('sort_order')->default(0),
                        ])
                        ->columns(3)
                        ->addActionLabel('Add step')
                        ->orderColumn('sort_order')
                        ->columnSpanFull(),
                ])
                ->columns(3),

            // ── The Difference ────────────────────────────────────────────
            Section::make('"The Difference" Section')
                ->description('The dark background feature cards')
                ->collapsible()
                ->schema([
                    TextInput::make('diff_heading')
                        ->label('Section Heading')
                        ->placeholder('The difference.'),

                    TextInput::make('diff_sub')
                        ->label('Section Subtitle')
                        ->placeholder('Why Choose Us for Moving, Delivery & Junk Removal'),

                    Repeater::make('differenceCards')
                        ->label('Feature Cards')
                        ->relationship()
                        ->schema([
                            TextInput::make('title')
                                ->label('Card Title')
                                ->required()
                                ->columnSpan(1),
                            Textarea::make('description')
                                ->label('Card Description')
                                ->required()
                                ->rows(2)
                                ->columnSpan(2),
                            Hidden::make('sort_order')->default(0),
                        ])
                        ->columns(3)
                        ->addActionLabel('Add card')
                        ->orderColumn('sort_order')
                        ->columnSpanFull(),
                ])
                ->columns(2),

            // ── Pricing ───────────────────────────────────────────────────
            Section::make('Pricing Section')
                ->collapsible()
                ->schema([
                    TextInput::make('pricing_heading')
                        ->label('Pricing Heading')
                        ->placeholder('What Does It Cost to Move?'),

                    TextInput::make('pricing_sub')
                        ->label('Pricing Subtitle')
                        ->placeholder('Transparent, upfront pricing.'),

                    Textarea::make('pricing_note')
                        ->label('Note below price cards')
                        ->rows(2)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            // ── Why Us ────────────────────────────────────────────────────
            Section::make('"Why Us" Section')
                ->collapsible()
                ->schema([
                    TextInput::make('why_heading')
                        ->label('Section Heading')
                        ->placeholder('Why Thousands Choose Us'),

                    Textarea::make('why_sub')
                        ->label('Section Subtitle')
                        ->rows(2)
                        ->columnSpanFull(),
                ])
                ->columns(1),

            // ── CTA Banner ────────────────────────────────────────────────
            Section::make('CTA Banner Section')
                ->description('The gradient banner at the bottom of the page')
                ->collapsible()
                ->schema([
                    TextInput::make('cta_heading')
                        ->label('Heading')
                        ->placeholder('Moving, Delivery & Junk Removal Near You'),

                    Textarea::make('cta_sub')
                        ->label('Subtitle')
                        ->rows(2),

                    TextInput::make('cta_btn_primary')
                        ->label('Primary Button Label')
                        ->placeholder('See prices'),

                    TextInput::make('cta_btn_secondary')
                        ->label('Secondary Button Label')
                        ->placeholder('Book in 60 Seconds'),
                ])
                ->columns(2),

            // ── App Download ──────────────────────────────────────────────
            Section::make('App Download Section')
                ->collapsible()
                ->schema([
                    TextInput::make('app_heading')
                        ->label('Heading')
                        ->placeholder('Book in 60 Seconds from Your Phone'),

                    Textarea::make('app_sub')
                        ->label('Description')
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->columns(1),

        ]);
    }
}