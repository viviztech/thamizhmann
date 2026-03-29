<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentArticlesWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'சமீபத்திய கட்டுரைகள்';

    public function table(Table $table): Table
    {
        return $table
            ->query(Article::latest()->limit(5))
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('தலைப்பு')
                    ->limit(50),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('பிரிவு'),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('நிலை')
                    ->colors([
                        'warning' => 'draft',
                        'success' => 'published',
                        'info' => 'scheduled',
                    ]),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('உருவாக்கியது')
                    ->dateTime('d/m/Y H:i'),
            ]);
    }
}
