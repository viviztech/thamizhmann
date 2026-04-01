<div class="min-h-screen">

    {{-- ═══════════════════════════════════════════════
         SEARCH HEADER
    ═══════════════════════════════════════════════ --}}
    <div class="bg-[#F9F6F2] dark:bg-[#071020] border-b border-[#E8E4DE] dark:border-[#1A2E4A]">
        <div class="max-w-4xl mx-auto px-4 py-10">
            <h1 class="text-2xl font-tamil-serif font-black mb-6 text-center">
                @if($query)
                    <span class="text-[#6B7280] dark:text-[#9CA3AF] text-lg font-inter font-normal block mb-1">தேடல் முடிவுகள்:</span>
                    "{{ $query }}"
                @else
                    தேடல்
                @endif
            </h1>

            {{-- Search input --}}
            <div class="relative max-w-2xl mx-auto">
                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-[#9CA3AF]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input
                    wire:model.live.debounce.300ms="query"
                    type="text"
                    placeholder="தலைப்பு, கட்டுரை தேடுக..."
                    class="w-full pl-12 pr-5 py-4 text-lg rounded-2xl border-2 border-[#E8E4DE] dark:border-[#1A2E4A] bg-white dark:bg-[#0F1E35] focus:outline-none focus:border-[#8B0000] dark:focus:border-[#C41E3A] font-tamil shadow-sm transition-colors"
                    autofocus
                >
                @if($query)
                <button wire:click="$set('query', '')"
                        class="absolute inset-y-0 right-4 flex items-center text-[#9CA3AF] hover:text-[#6B7280] transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                @endif
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════
         RESULTS
    ═══════════════════════════════════════════════ --}}
    <div class="max-w-6xl mx-auto px-4 py-10">

        @if(strlen($query) < 2)
        {{-- Empty state --}}
        <div class="text-center py-20">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-[#F3EDE5] dark:bg-[#1E2D45] mb-6">
                <svg class="w-10 h-10 text-[#C4A44B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <p class="text-xl font-tamil text-[#6B7280] dark:text-[#9CA3AF] mb-2">என்ன தேடுகிறீர்கள்?</p>
            <p class="text-sm text-[#9CA3AF] font-inter">குறைந்தது 2 எழுத்துக்கள் தட்டச்சு செய்யவும்</p>
        </div>

        @elseif($articles->isEmpty() && $issues->isEmpty())
        {{-- No results --}}
        <div class="text-center py-20">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-[#F3EDE5] dark:bg-[#1E2D45] mb-6">
                <svg class="w-10 h-10 text-[#9CA3AF]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-xl font-tamil text-[#374151] dark:text-[#D1D5DB] mb-2">
                "<span class="text-[#8B0000] dark:text-[#C41E3A]">{{ $query }}</span>" - க்கான முடிவுகள் இல்லை
            </p>
            <p class="text-sm text-[#9CA3AF] font-inter mb-8">வேறு வார்த்தைகளில் தேட முயற்சிக்கவும்</p>
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-[#8B0000] dark:text-[#C41E3A] hover:underline font-tamil">
                ← முகப்பு பக்கம்
            </a>
        </div>

        @else

        {{-- Result count --}}
        <p class="text-sm text-[#9CA3AF] font-inter mb-8">
            {{ $articles->count() + $issues->count() }} முடிவுகள் கிடைத்தன
            <span class="text-[#8B0000] dark:text-[#C41E3A] font-semibold">"{{ $query }}"</span> க்காக
        </p>

        {{-- Issues results --}}
        @if($issues->isNotEmpty())
        <div class="mb-12">
            <div class="flex items-center gap-2 mb-5">
                <span class="w-3 h-3 bg-[#8B0000] rounded-sm rotate-45"></span>
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#8B0000] dark:text-[#C41E3A] font-inter">
                    இதழ்கள் <span class="text-[#9CA3AF] font-normal">({{ $issues->count() }})</span>
                </h2>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                @foreach($issues as $issue)
                <x-issue-card :issue="$issue" />
                @endforeach
            </div>
        </div>
        @endif

        {{-- Article results --}}
        @if($articles->isNotEmpty())
        <div>
            <div class="flex items-center gap-2 mb-5">
                <span class="w-3 h-3 bg-[#8B0000] rounded-sm rotate-45"></span>
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#8B0000] dark:text-[#C41E3A] font-inter">
                    கட்டுரைகள் <span class="text-[#9CA3AF] font-normal">({{ $articles->count() }})</span>
                </h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($articles as $article)
                <x-article-card :article="$article" />
                @endforeach
            </div>
        </div>
        @endif

        @endif
    </div>
</div>
