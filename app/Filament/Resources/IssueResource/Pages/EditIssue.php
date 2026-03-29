<?php

namespace App\Filament\Resources\IssueResource\Pages;

use App\Filament\Resources\IssueResource;
use App\Services\AiSeoService;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditIssue extends EditRecord
{
    protected static string $resource = IssueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('generateAiSeo')
                ->label('AI SEO உருவாக்கு')
                ->icon('heroicon-o-sparkles')
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading('AI SEO உருவாக்கு')
                ->modalDescription('Claude AI மூலம் இந்த இதழுக்கான SEO தகவல்களை தானாக உருவாக்கும். ஏற்கனவே உள்ள SEO தகவல்கள் மேலெழுதப்படும்.')
                ->modalSubmitActionLabel('உருவாக்கு')
                ->action(function () {
                    $issue = $this->record;
                    $service = app(AiSeoService::class);
                    $seoData = $service->generateIssueSeo($issue);

                    if (empty($seoData)) {
                        Notification::make()
                            ->title('AI SEO தோல்வி')
                            ->body('Claude API இணைப்பில் பிழை. ANTHROPIC_API_KEY சரிபார்க்கவும்.')
                            ->danger()
                            ->send();
                        return;
                    }

                    $service->applyToIssue($issue, $seoData);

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
