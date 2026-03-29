<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationGroup = 'வகைப்படுத்தல்';

    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return 'பிரிவு';
    }

    public static function getPluralModelLabel(): string
    {
        return 'பிரிவுகள்';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('பெயர்')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('slug')
                ->label('Slug')
                ->maxLength(255),

            Forms\Components\Textarea::make('description')
                ->label('விளக்கம்')
                ->rows(3)
                ->columnSpanFull(),

            Forms\Components\Select::make('parent_id')
                ->label('பெற்றோர் பிரிவு')
                ->relationship('parent', 'name')
                ->searchable()
                ->nullable(),

            Forms\Components\ColorPicker::make('color')
                ->label('நிறம்')
                ->default('#8B0000'),

            Forms\Components\TextInput::make('icon')
                ->label('ஐகான் (Heroicon)')
                ->placeholder('heroicon-o-newspaper'),

            Forms\Components\TextInput::make('order')
                ->label('வரிசை')
                ->numeric()
                ->default(0),

            Forms\Components\Toggle::make('is_active')
                ->label('செயலில்')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ColorColumn::make('color')
                    ->label('நிறம்'),

                Tables\Columns\TextColumn::make('name')
                    ->label('பெயர்')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug'),

                Tables\Columns\TextColumn::make('parent.name')
                    ->label('பெற்றோர்')
                    ->default('-'),

                Tables\Columns\TextColumn::make('articles_count')
                    ->label('கட்டுரைகள்')
                    ->counts('articles'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('செயலில்')
                    ->boolean(),

                Tables\Columns\TextColumn::make('order')
                    ->label('வரிசை')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('order');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
