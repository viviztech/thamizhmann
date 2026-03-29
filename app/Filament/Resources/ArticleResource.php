<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Models\Article;
use App\Models\Category;
use App\Models\Issue;
use AwcodesTipTapEditor\TipTapEditor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'உள்ளடக்கம்';

    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return 'கட்டுரை';
    }

    public static function getPluralModelLabel(): string
    {
        return 'கட்டுரைகள்';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('Article')
                ->tabs([
                    Forms\Components\Tabs\Tab::make('உள்ளடக்கம்')
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->label('தலைப்பு')
                                ->required()
                                ->maxLength(500)
                                ->columnSpanFull(),

                            Forms\Components\Textarea::make('excerpt')
                                ->label('சுருக்கம்')
                                ->rows(3)
                                ->columnSpanFull(),

                            Forms\Components\RichEditor::make('body')
                                ->label('உடல்')
                                ->required()
                                ->columnSpanFull(),
                        ]),

                    Forms\Components\Tabs\Tab::make('வகைப்படுத்தல்')
                        ->schema([
                            Forms\Components\Select::make('category_id')
                                ->label('பிரிவு')
                                ->relationship('category', 'name')
                                ->required()
                                ->searchable(),

                            Forms\Components\Select::make('tags')
                                ->label('குறிச்சொற்கள்')
                                ->relationship('tags', 'name')
                                ->multiple()
                                ->searchable()
                                ->createOptionForm([
                                    Forms\Components\TextInput::make('name')->required(),
                                ]),

                            Forms\Components\Select::make('issue_id')
                                ->label('இதழ்')
                                ->relationship('issue', 'title')
                                ->searchable()
                                ->nullable(),
                        ]),

                    Forms\Components\Tabs\Tab::make('வெளியீடு')
                        ->schema([
                            Forms\Components\Select::make('status')
                                ->label('நிலை')
                                ->options([
                                    'draft' => 'வரைவு',
                                    'published' => 'வெளியிடப்பட்டது',
                                    'scheduled' => 'திட்டமிடப்பட்டது',
                                ])
                                ->required(),

                            Forms\Components\DateTimePicker::make('published_at')
                                ->label('வெளியீட்டு தேதி'),

                            Forms\Components\Toggle::make('is_featured')
                                ->label('சிறப்பு கட்டுரை'),

                            Forms\Components\Toggle::make('is_cover_story')
                                ->label('முன்பக்க கதை'),

                            Forms\Components\SpatieMediaLibraryFileUpload::make('featured_image')
                                ->label('சிறப்பு படம்')
                                ->collection('featured_image')
                                ->image()
                                ->imageEditor(),
                        ]),

                    Forms\Components\Tabs\Tab::make('SEO')
                        ->schema([
                            Forms\Components\Section::make()
                                ->relationship('seoMeta')
                                ->schema([
                                    Forms\Components\TextInput::make('meta_title')
                                        ->label('Meta தலைப்பு')
                                        ->maxLength(70),

                                    Forms\Components\Textarea::make('meta_description')
                                        ->label('Meta விளக்கம்')
                                        ->rows(3)
                                        ->maxLength(160),

                                    Forms\Components\TextInput::make('meta_keywords')
                                        ->label('Meta குறிச்சொற்கள்'),

                                    Forms\Components\TextInput::make('focus_keyword')
                                        ->label('கவனம் குறிச்சொல்'),

                                    Forms\Components\TextInput::make('og_title')
                                        ->label('OG தலைப்பு'),

                                    Forms\Components\Textarea::make('og_description')
                                        ->label('OG விளக்கம்')
                                        ->rows(2),

                                    Forms\Components\FileUpload::make('og_image')
                                        ->label('OG படம்')
                                        ->image(),

                                    Forms\Components\TextInput::make('canonical_url')
                                        ->label('Canonical URL')
                                        ->url(),

                                    Forms\Components\Select::make('robots')
                                        ->label('Robots')
                                        ->options([
                                            'index,follow' => 'index, follow',
                                            'noindex,follow' => 'noindex, follow',
                                            'index,nofollow' => 'index, nofollow',
                                            'noindex,nofollow' => 'noindex, nofollow',
                                        ])
                                        ->default('index,follow'),
                                ]),
                        ]),
                ])
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\SpatieMediaLibraryImageColumn::make('featured_image')
                    ->label('')
                    ->collection('featured_image')
                    ->width(60)
                    ->height(40),

                Tables\Columns\TextColumn::make('title')
                    ->label('தலைப்பு')
                    ->searchable()
                    ->limit(50)
                    ->sortable(),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('பிரிவு')
                    ->badge()
                    ->color(fn ($record) => $record->category?->color ? 'gray' : 'primary'),

                Tables\Columns\TextColumn::make('author.name')
                    ->label('ஆசிரியர்')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('நிலை')
                    ->colors([
                        'warning' => 'draft',
                        'success' => 'published',
                        'info' => 'scheduled',
                    ]),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('சிறப்பு')
                    ->boolean(),

                Tables\Columns\TextColumn::make('view_count')
                    ->label('பார்வைகள்')
                    ->sortable(),

                Tables\Columns\TextColumn::make('published_at')
                    ->label('வெளியீட்டு தேதி')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'வரைவு',
                        'published' => 'வெளியிடப்பட்டது',
                        'scheduled' => 'திட்டமிடப்பட்டது',
                    ]),

                Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'name'),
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
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}
