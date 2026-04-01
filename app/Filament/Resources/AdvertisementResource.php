<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdvertisementResource\Pages;
use App\Models\Advertisement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AdvertisementResource extends Resource
{
    protected static ?string $model = Advertisement::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $navigationGroup = 'வெளியீடு';

    protected static ?int $navigationSort = 5;

    public static function getModelLabel(): string
    {
        return 'விளம்பரம்';
    }

    public static function getPluralModelLabel(): string
    {
        return 'விளம்பரங்கள்';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('அடிப்படை தகவல்')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('விளம்பர பெயர்')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),

                    Forms\Components\Select::make('slot')
                        ->label('இடம் (Slot)')
                        ->options(Advertisement::$slots)
                        ->required()
                        ->native(false),

                    Forms\Components\Select::make('type')
                        ->label('வகை')
                        ->options([
                            'image'   => 'Image',
                            'html'    => 'Custom HTML',
                            'adsense' => 'Google AdSense',
                        ])
                        ->required()
                        ->native(false)
                        ->live(),

                    Forms\Components\Select::make('size')
                        ->label('அளவு')
                        ->options(Advertisement::$sizes)
                        ->native(false)
                        ->default('medium_rectangle'),

                    Forms\Components\TextInput::make('priority')
                        ->label('முன்னுரிமை')
                        ->numeric()
                        ->default(0)
                        ->helperText('அதிக எண் = அதிக முன்னுரிமை'),
                ])
                ->columns(2),

            Forms\Components\Section::make('Image விளம்பரம்')
                ->schema([
                    Forms\Components\TextInput::make('image_url')
                        ->label('Image URL')
                        ->url()
                        ->required()
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('url')
                        ->label('கிளிக் செய்யும் இணைப்பு (URL)')
                        ->url()
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('alt_text')
                        ->label('Alt Text')
                        ->maxLength(255)
                        ->columnSpanFull(),
                ])
                ->columns(1)
                ->visible(fn (Get $get) => $get('type') === 'image'),

            Forms\Components\Section::make('HTML / AdSense குறியீடு')
                ->schema([
                    Forms\Components\Textarea::make('html_code')
                        ->label('HTML Code')
                        ->rows(8)
                        ->required()
                        ->columnSpanFull(),
                ])
                ->visible(fn (Get $get) => in_array($get('type'), ['html', 'adsense'])),

            Forms\Components\Section::make('அமைவுகள்')
                ->schema([
                    Forms\Components\Toggle::make('is_active')
                        ->label('செயலில்')
                        ->default(true),

                    Forms\Components\Toggle::make('open_in_new_tab')
                        ->label('புதிய தாவலில் திற')
                        ->default(true),

                    Forms\Components\DatePicker::make('starts_at')
                        ->label('தொடக்க தேதி')
                        ->native(false),

                    Forms\Components\DatePicker::make('ends_at')
                        ->label('முடிவு தேதி')
                        ->native(false)
                        ->after('starts_at'),
                ])
                ->columns(2),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('பெயர்')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('slot')
                    ->label('இடம்')
                    ->formatStateUsing(fn ($state) => Advertisement::$slots[$state] ?? $state)
                    ->colors(['primary']),

                Tables\Columns\BadgeColumn::make('type')
                    ->label('வகை')
                    ->colors([
                        'success' => 'image',
                        'warning' => 'html',
                        'danger'  => 'adsense',
                    ]),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('செயலில்')
                    ->boolean(),

                Tables\Columns\TextColumn::make('impressions')
                    ->label('காட்சிகள்')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('clicks')
                    ->label('கிளிக்குகள்')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('ctr')
                    ->label('CTR %')
                    ->getStateUsing(fn ($record) => $record->ctr . '%'),

                Tables\Columns\TextColumn::make('ends_at')
                    ->label('முடிவு தேதி')
                    ->date()
                    ->sortable()
                    ->color(fn ($record) => $record->isExpired() ? 'danger' : null),

                Tables\Columns\TextColumn::make('priority')
                    ->label('முன்னுரிமை')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('slot')
                    ->label('இடம்')
                    ->options(Advertisement::$slots),

                Tables\Filters\SelectFilter::make('type')
                    ->label('வகை')
                    ->options([
                        'image'   => 'Image',
                        'html'    => 'Custom HTML',
                        'adsense' => 'Google AdSense',
                    ]),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('செயலில்'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('priority', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAdvertisements::route('/'),
            'create' => Pages\CreateAdvertisement::route('/create'),
            'edit'   => Pages\EditAdvertisement::route('/{record}/edit'),
        ];
    }
}
