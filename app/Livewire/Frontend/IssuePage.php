<?php

namespace App\Livewire\Frontend;

use App\Models\Issue;
use App\Services\MetaTagsService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.magazine')]
class IssuePage extends Component
{
    use WithPagination;

    public function boot(MetaTagsService $metaTagsService): void
    {
        $metaTagsService->setIssuesListMeta();
    }

    public function render()
    {
        $issues = Issue::published()
            ->latest('published_at')
            ->paginate(config('thamizhmann.pagination.issues', 12));

        $years = Issue::published()
            ->selectRaw('DISTINCT year')
            ->orderBy('year', 'desc')
            ->pluck('year');

        return view('livewire.frontend.issue-page', compact('issues', 'years'));
    }
}
