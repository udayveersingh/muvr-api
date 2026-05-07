<?php
// app/Filament/Resources/PageContentResource.php
// Admin panel for managing ALL page content
// Sections are grouped by tabs so admin knows exactly what each field controls

namespace App\Filament\Resources;

use App\Filament\Resources\PageContentResource\Pages;
use App\Models\PageContent;
use App\Models\Category;
use App\Models\City;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PageContentResource extends Resource
{
    protected static ?string $model = PageContent::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Page Content';
    protected static ?string $navigationGroup = 'Content';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([

            // ── Page identifier ──────────────────────────────────────────
            Forms\Components\Section::make('Page Identity')
                ->description('Which page does this content belong to?')
                ->schema([
                    Forms\Components\Select::make('type')
                        ->options([
                            'home'     => '🏠 Home Page',
                            'category' => '📂 Category Page (Moving/Delivery/Junk Removal)',
                            'city'     => '🏙️ City Page (e.g. Los Angeles Moving)',
                            'service'  => '🔧 Service Page',
                        ])
                        ->required()
                        ->live()
                        ->columnSpanFull(),

                    Forms\Components\Select::make('category_id')
                        ->label('Category')
                        ->options(Category::pluck('name', 'id'))
                        ->searchable()
                        ->visible(fn($get) => in_array($get('type'), ['category', 'city', 'service'])),

                    Forms\Components\Select::make('city_id')
                        ->label('City')
                        ->options(City::orderBy('name')->pluck('name', 'id'))
                        ->searchable()
                        ->visible(fn($get) => $get('type') === 'city'),
                ])
                ->columns(2),

            // ── SEO ──────────────────────────────────────────────────────
            Forms\Components\Section::make('SEO Meta Tags')
                ->description('What Google sees for this page')
                ->collapsible()
                ->schema([
                    Forms\Components\TextInput::make('meta_title')
                        ->label('Page Title (shown in browser tab + Google)')
                        ->placeholder('e.g. Book Movers in Los Angeles | 60-Second Booking')
                        ->maxLength(70)
                        ->helperText('Keep under 60 characters for best SEO')
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('meta_desc')
                        ->label('Meta Description (shown in Google results)')
                        ->placeholder('e.g. Book insured Los Angeles movers in 60 seconds...')
                        ->rows(3)
                        ->maxLength(160)
                        ->helperText('Keep under 155 characters')
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('intro_paragraph')
                        ->label('SEO Intro Paragraph (shown below hero/trust bar)')
                        ->placeholder('Keyword-rich paragraph shown on the page for SEO...')
                        ->rows(4)
                        ->columnSpanFull(),
                ]),

            // ── Hero ──────────────────────────────────────────────────────
            Forms\Components\Section::make('Hero Section')
                ->description('The top banner with the booking widget')
                ->collapsible()
                ->schema([
                    Forms\Components\TextInput::make('hero_badge')
                        ->label('Badge text (small pill above heading)')
                        ->placeholder('⚡ Same-day available'),

                    Forms\Components\TextInput::make('hero_heading')
                        ->label('Main Heading (H1)')
                        ->placeholder('Moving, Delivery & Junk Removal in 60 Seconds')
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('hero_sub')
                        ->label('Subtitle / Description')
                        ->placeholder('Book vetted, insured pros in 1,000+ cities...')
                        ->rows(2)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            // ── What We Handle / Services ─────────────────────────────────
            Forms\Components\Section::make('"What We Handle" Section')
                ->description('The 3 category cards section')
                ->collapsible()
                ->schema([
                    Forms\Components\TextInput::make('handle_heading')
                        ->label('Section Heading')
                        ->placeholder('What we handle.'),

                    Forms\Components\TextInput::make('services_heading')
                        ->label('Services Grid Heading (on category pages)')
                        ->placeholder('Every Type of Move, Handled'),

                    Forms\Components\Textarea::make('services_sub')
                        ->label('Services Grid Subtitle')
                        ->rows(2)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            // ── How It Works ──────────────────────────────────────────────
            Forms\Components\Section::make('"How It Works" Section')
                ->description('The 3-step process section')
                ->collapsible()
                ->schema([
                    Forms\Components\TextInput::make('hiw_heading')
                        ->label('Section Heading')
                        ->placeholder('Booked. Matched. Done.'),

                    Forms\Components\TextInput::make('hiw_sub')
                        ->label('Section Subtitle')
                        ->placeholder('How to Book in 60 Seconds'),

                    Forms\Components\TextInput::make('hiw_cta_label')
                        ->label('CTA Button Label')
                        ->placeholder('Book Now'),

                    // Steps repeater
                    Forms\Components\Repeater::make('howItWorksSteps')
                        ->label('Steps')
                        ->relationship()
                        ->schema([
                            Forms\Components\TextInput::make('step_number')
                                ->label('Step #')
                                ->numeric()
                                ->required()
                                ->columnSpan(1),
                            Forms\Components\TextInput::make('title')
                                ->label('Step Title')
                                ->required()
                                ->columnSpan(2),
                            Forms\Components\Textarea::make('description')
                                ->label('Step Description')
                                ->rows(2)
                                ->required()
                                ->columnSpanFull(),
                            Forms\Components\Hidden::make('sort_order')
                                ->default(0),
                        ])
                        ->columns(3)
                        ->addActionLabel('Add step')
                        ->orderColumn('sort_order')
                        ->columnSpanFull(),
                ])
                ->columns(3),

            // ── The Difference ────────────────────────────────────────────
            Forms\Components\Section::make('"The Difference" Section')
                ->description('The dark background feature cards section')
                ->collapsible()
                ->schema([
                    Forms\Components\TextInput::make('diff_heading')
                        ->label('Section Heading')
                        ->placeholder('The difference.'),

                    Forms\Components\TextInput::make('diff_sub')
                        ->label('Section Subtitle')
                        ->placeholder('Why Choose Us for Moving, Delivery & Junk Removal'),

                    Forms\Components\Repeater::make('differenceCards')
                        ->label('Feature Cards')
                        ->relationship()
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->required()
                                ->columnSpan(1),
                            Forms\Components\Textarea::make('description')
                                ->required()
                                ->rows(2)
                                ->columnSpan(2),
                            Forms\Components\Hidden::make('sort_order')->default(0),
                        ])
                        ->columns(3)
                        ->addActionLabel('Add card')
                        ->orderColumn('sort_order')
                        ->columnSpanFull(),
                ])
                ->columns(2),

            // ── Pricing ───────────────────────────────────────────────────
            Forms\Components\Section::make('Pricing Section')
                ->collapsible()
                ->schema([
                    Forms\Components\TextInput::make('pricing_heading')
                        ->label('Pricing Heading')
                        ->placeholder('What Does It Cost to Move?'),

                    Forms\Components\TextInput::make('pricing_sub')
                        ->label('Pricing Subtitle')
                        ->placeholder('Transparent, upfront pricing.'),

                    Forms\Components\Textarea::make('pricing_note')
                        ->label('Note below price cards')
                        ->rows(2)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            // ── Why Us ────────────────────────────────────────────────────
            Forms\Components\Section::make('"Why Us" Section')
                ->collapsible()
                ->schema([
                    Forms\Components\TextInput::make('why_heading')
                        ->label('Section Heading')
                        ->placeholder('Why Thousands Choose Us'),

                    Forms\Components\Textarea::make('why_sub')
                        ->label('Section Subtitle')
                        ->rows(2)
                        ->columnSpanFull(),
                ])
                ->columns(1),

            // ── CTA Banner ────────────────────────────────────────────────
            Forms\Components\Section::make('CTA Banner Section')
                ->description('The gradient banner at the bottom')
                ->collapsible()
                ->schema([
                    Forms\Components\TextInput::make('cta_heading')
                        ->label('Heading')
                        ->placeholder('Moving, Delivery & Junk Removal Near You'),

                    Forms\Components\Textarea::make('cta_sub')
                        ->label('Subtitle')
                        ->rows(2),

                    Forms\Components\TextInput::make('cta_btn_primary')
                        ->label('Primary Button Label')
                        ->placeholder('See prices'),

                    Forms\Components\TextInput::make('cta_btn_secondary')
                        ->label('Secondary Button Label')
                        ->placeholder('Book in 60 Seconds'),
                ])
                ->columns(2),

            // ── App Download ──────────────────────────────────────────────
            Forms\Components\Section::make('App Download Section')
                ->collapsible()
                ->schema([
                    Forms\Components\TextInput::make('app_heading')
                        ->label('Heading')
                        ->placeholder('Book in 60 Seconds from Your Phone'),

                    Forms\Components\Textarea::make('app_sub')
                        ->label('Description')
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->columns(1),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\BadgeColumn::make('type')
                    ->colors([
                        'success' => 'home',
                        'primary' => 'category',
                        'warning' => 'city',
                        'danger'  => 'service',
                    ]),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('city.name')
                    ->label('City')
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('meta_title')
                    ->label('Page Title')
                    ->limit(50)
                    ->placeholder('Not set'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'home'     => 'Home',
                        'category' => 'Category',
                        'city'     => 'City',
                        'service'  => 'Service',
                    ]),
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name'),
            ])
            ->defaultSort('type')
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPageContents::route('/'),
            'create' => Pages\CreatePageContent::route('/create'),
            'edit'   => Pages\EditPageContent::route('/{record}/edit'),
        ];
    }
}