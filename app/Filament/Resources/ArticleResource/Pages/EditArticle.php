<?php

namespace App\Filament\Resources\ArticleResource\Pages;

use App\Filament\Resources\ArticleResource;
use App\Services\AiSeoService;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditArticle extends EditRecord
{
    protected static string $resource = ArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('generateAiSeo')
                ->label('AI SEO உருவாக்கு')
                ->icon('heroicon-o-sparkles')
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading('AI SEO உருவாக்கு')
                ->modalDescription('Claude AI மூலம் இந்த கட்டுரைக்கான SEO தகவல்களை தானாக உருவாக்கும். ஏற்கனவே உள்ள SEO தகவல்கள் மேலெழுதப்படும்.')
                ->modalSubmitActionLabel('உருவாக்கு')
                ->action(function () {
                    $article = $this->record->load(['category', 'author', 'tags']);
                    $service = app(AiSeoService::class);
                    $seoData = $service->generateArticleSeo($article);

                    if (empty($seoData)) {
                        Notification::make()
                            ->title('AI SEO தோல்வி')
                            ->body('Claude API இணைப்பில் பிழை. ANTHROPIC_API_KEY சரிபார்க்கவும்.')
                            ->danger()
                            ->send();
                        return;
                    }

                    $service->applyToArticle($article, $seoData);

                    Notification::make()
                        ->title('AI SEO உருவாக்கப்பட்டது')
                        ->body('SEO தகவல்கள் வெற்றிகரமாக புதுப்பிக்கப்பட்டன.')
                        ->success()
                        ->send();

                    $this->refreshFormData(['seoMeta']);
                }),

            Actions\DeleteAction::make(),
        ];
    }
}
