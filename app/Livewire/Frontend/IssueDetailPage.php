<?php

namespace App\Livewire\Frontend;

use App\Models\Issue;
use App\Services\MetaTagsService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.magazine')]
class IssueDetailPage extends Component
{
    public Issue $issue;

    public function boot(MetaTagsService $metaTagsService): void
    {
        if ($this->issue->exists) {
            $metaTagsService->setIssueMeta($this->issue);
        }
    }

    public function mount(string $slug): void
    {
        $this->issue = Issue::published()
            ->with(['articles.category', 'seoMeta'])
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function downloadPdf(): void
    {
        $this->issue->increment('downloads_count');
        $this->redirect(
            $this->issue->getFirstMediaUrl('pdf') ?: $this->issue->pdf_path
        );
    }

    public function render()
    {
        return view('livewire.frontend.issue-detail-page');
    }
}
