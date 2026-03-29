<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubscriberResource\Pages;
use App\Models\Subscriber;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SubscriberResource extends Resource
{
    protected static ?string $model = Subscriber::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationGroup = 'நிர்வாகம்';

    protected static ?int $navigationSort = 2;

    public static function getModelLabel(): string
    {
        return 'சந்தாதாரர்';
    }

    public static function getPluralModelLabel(): string
    {
        return 'சந்தாதாரர்கள்';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('பெயர்'),

            Forms\Components\TextInput::make('email')
                ->label('மின்னஞ்சல்')
                ->email()
                ->required()
                ->unique(ignoreRecord: true),

            Forms\Components\TextInput::make('phone')
                ->label('தொலைபேசி'),

            Forms\Components\Select::make('status')
                ->label('நிலை')
                ->options([
                    'active' => 'செயலில்',
                    'unsubscribed' => 'சந்தா நிறுத்தப்பட்டது',
                    'bounced' => 'திரும்பியது',
                ])
                ->default('active'),

            Forms\Components\Select::make('source')
                ->label('மூலம்')
                ->options([
                    'web' => 'இணையம்',
                    'api' => 'API',
                    'import' => 'இறக்குமதி',
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('email')
                    ->label('மின்னஞ்சல்')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('பெயர்')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('நிலை')
                    ->colors([
                        'success' => 'active',
                        'warning' => 'unsubscribed',
                        'danger' => 'bounced',
                    ]),

                Tables\Columns\TextColumn::make('source')
                    ->label('மூலம்'),

                Tables\Columns\TextColumn::make('subscribed_at')
                    ->label('சந்தா தேதி')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'செயலில்',
                        'unsubscribed' => 'சந்தா நிறுத்தப்பட்டது',
                    ]),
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
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubscribers::route('/'),
            'create' => Pages\CreateSubscriber::route('/create'),
            'edit' => Pages\EditSubscriber::route('/{record}/edit'),
        ];
    }
}
