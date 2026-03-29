<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'நிர்வாகம்';

    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return 'பயனர்';
    }

    public static function getPluralModelLabel(): string
    {
        return 'பயனர்கள்';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('பெயர்')
                ->required(),

            Forms\Components\TextInput::make('email')
                ->label('மின்னஞ்சல்')
                ->email()
                ->required()
                ->unique(ignoreRecord: true),

            Forms\Components\TextInput::make('password')
                ->label('கடவுச்சொல்')
                ->password()
                ->dehydrated(fn ($state) => filled($state))
                ->required(fn (string $context) => $context === 'create'),

            Forms\Components\Select::make('role')
                ->label('பங்கு')
                ->options([
                    'admin' => 'நிர்வாகி',
                    'editor' => 'ஆசிரியர்',
                    'author' => 'எழுத்தாளர்',
                    'subscriber' => 'சந்தாதாரர்',
                ])
                ->required(),

            Forms\Components\Textarea::make('bio')
                ->label('சுயவிவரம்')
                ->rows(3)
                ->columnSpanFull(),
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

                Tables\Columns\TextColumn::make('email')
                    ->label('மின்னஞ்சல்')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('role')
                    ->label('பங்கு')
                    ->colors([
                        'danger' => 'admin',
                        'warning' => 'editor',
                        'success' => 'author',
                        'gray' => 'subscriber',
                    ]),

                Tables\Columns\TextColumn::make('articles_count')
                    ->label('கட்டுரைகள்')
                    ->counts('articles'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('சேர்ந்த தேதி')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'admin' => 'நிர்வாகி',
                        'editor' => 'ஆசிரியர்',
                        'author' => 'எழுத்தாளர்',
                        'subscriber' => 'சந்தாதாரர்',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
