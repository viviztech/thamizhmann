<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IssueResource\Pages;
use App\Models\Issue;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class IssueResource extends Resource
{
    protected static ?string $model = Issue::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationGroup = 'உள்ளடக்கம்';

    protected static ?int $navigationSort = 2;

    public static function getModelLabel(): string
    {
        return 'இதழ்';
    }

    public static function getPluralModelLabel(): string
    {
        return 'இதழ்கள்';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('Issue')
                ->tabs([
                    Forms\Components\Tabs\Tab::make('விவரங்கள்')
                        ->schema([
                            Forms\Components\Section::make('இதழ் விவரங்கள்')
                                ->schema([
                                    Forms\Components\TextInput::make('title')
                                        ->label('தலைப்பு')
                                        ->required()
                                        ->columnSpanFull(),

                                    Forms\Components\Select::make('month')
                                        ->label('மாதம்')
                                        ->options([
                                            1 => 'ஜனவரி', 2 => 'பிப்ரவரி', 3 => 'மார்ச்',
                                            4 => 'ஏப்ரல்', 5 => 'மே', 6 => 'ஜூன்',
                                            7 => 'ஜூலை', 8 => 'ஆகஸ்ட்', 9 => 'செப்டம்பர்',
                                            10 => 'அக்டோபர்', 11 => 'நவம்பர்', 12 => 'டிசம்பர்',
                                        ])
                                        ->required(),

                                    Forms\Components\TextInput::make('year')
                                        ->label('ஆண்டு')
                                        ->numeric()
                                        ->required(),

                                    Forms\Components\TextInput::make('volume_number')
                                        ->label('தொகுதி எண்')
                                        ->numeric(),

                                    Forms\Components\TextInput::make('issue_number')
                                        ->label('இதழ் எண்')
                                        ->numeric(),

                                    Forms\Components\Textarea::make('description')
                                        ->label('விளக்கம்')
                                        ->rows(4)
                                        ->columnSpanFull(),
                                ])->columns(2),

                            Forms\Components\Section::make('மீடியா')
                                ->schema([
                                    Forms\Components\SpatieMediaLibraryFileUpload::make('cover_image')
                                        ->label('அட்டைப் படம்')
                                        ->collection('cover_image')
                                        ->image()
                                        ->imageEditor(),

                                    Forms\Components\SpatieMediaLibraryFileUpload::make('pdf')
                                        ->label('PDF இதழ்')
                                        ->collection('pdf')
                                        ->acceptedFileTypes(['application/pdf']),

                                    Forms\Components\TextInput::make('pdf_preview_pages')
                                        ->label('Preview பக்கங்கள்')
                                        ->numeric()
                                        ->default(5),
                                ]),

                            Forms\Components\Section::make('வெளியீடு')
                                ->schema([
                                    Forms\Components\Select::make('status')
                                        ->label('நிலை')
                                        ->options([
                                            'draft' => 'வரைவு',
                                            'published' => 'வெளியிடப்பட்டது',
                                        ])
                                        ->required(),

                                    Forms\Components\DateTimePicker::make('published_at')
                                        ->label('வெளியீட்டு தேதி'),
                                ]),
                        ]),

                    Forms\Components\Tabs\Tab::make('SEO')
                        ->schema([
                            Forms\Components\Section::make()
                                ->relationship('seoMeta')
                                ->schema([
                                    Forms\Components\TextInput::make('meta_title')
                                        ->label('Meta தலைப்பு')
                                        ->maxLength(70)
                                        ->helperText('Max 60 characters recommended'),

                                    Forms\Components\Textarea::make('meta_description')
                                        ->label('Meta விளக்கம்')
                                        ->rows(3)
                                        ->maxLength(160)
                                        ->helperText('Max 155 characters recommended'),

                                    Forms\Components\TextInput::make('meta_keywords')
                                        ->label('Meta குறிச்சொற்கள்')
                                        ->helperText('Comma-separated Tamil keywords'),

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

                                    Forms\Components\Placeholder::make('ai_info')
                                        ->label('')
                                        ->content('AI SEO உருவாக்க மேலே உள்ள "AI SEO உருவாக்கு" பொத்தானை அழுத்தவும்.'),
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
                Tables\Columns\SpatieMediaLibraryImageColumn::make('cover_image')
                    ->label('')
                    ->collection('cover_image')
                    ->width(50)
                    ->height(70),

                Tables\Columns\TextColumn::make('title')
                    ->label('தலைப்பு')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('month')
                    ->label('மாதம்')
                    ->formatStateUsing(fn ($state) => [
                        1 => 'ஜனவரி', 2 => 'பிப்ரவரி', 3 => 'மார்ச்',
                        4 => 'ஏப்ரல்', 5 => 'மே', 6 => 'ஜூன்',
                        7 => 'ஜூலை', 8 => 'ஆகஸ்ட்', 9 => 'செப்டம்பர்',
                        10 => 'அக்டோபர்', 11 => 'நவம்பர்', 12 => 'டிசம்பர்',
                    ][$state] ?? $state),

                Tables\Columns\TextColumn::make('year')
                    ->label('ஆண்டு')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('நிலை')
                    ->colors([
                        'warning' => 'draft',
                        'success' => 'published',
                    ]),

                Tables\Columns\TextColumn::make('downloads_count')
                    ->label('பதிவிறக்கங்கள்')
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
            ->defaultSort('year', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListIssues::route('/'),
            'create' => Pages\CreateIssue::route('/create'),
            'edit' => Pages\EditIssue::route('/{record}/edit'),
        ];
    }
}
