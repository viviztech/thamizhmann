<div>
    {{-- ═══════════════════════════════════════════════
         CATEGORY HEADER
    ═══════════════════════════════════════════════ --}}
    <div class="relative overflow-hidden">
        {{-- Background with category color tint --}}
        <div class="absolute inset-0" style="background: linear-gradient(135deg, {{ $this->category->color }}15 0%, transparent 60%)"></div>
        <div class="absolute bottom-0 left-0 right-0 h-px"
             style="background: linear-gradient(90deg, transparent, {{ $this->category->color }}, transparent)"></div>

        <div class="relative max-w-7xl mx-auto px-4 py-10">
            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-1.5 text-xs text-[#9CA3AF] font-inter mb-6">
                <a href="{{ route('home') }}" class="hover:text-[#8B0000] transition-colors">முகப்பு</a>
                <span>/</span>
                <span class="text-[#374151] dark:text-[#D1D5DB]">{{ $this->category->name }}</span>
            </nav>

            <div class="flex items-start gap-5">
                {{-- Color accent bar --}}
                <div class="hidden sm:block w-2 h-16 rounded-full flex-shrink-0 mt-1"
                     style="background-color: {{ $this->category->color }}"></div>

                <div>
                    <h1 class="text-4xl md:text-5xl font-tamil-serif font-black leading-tight mb-2"
                        style="color: {{ $this->category->color }}">
                        {{ $this->category->name }}
                    </h1>
                    @if($this->category->description)
                    <p class="text-[#6B7280] dark:text-[#9CA3AF] font-tamil text-base max-w-2xl leading-relaxed">
                        {{ $this->category->description }}
                    </p>
                    @endif
                    <p class="text-xs text-[#9CA3AF] font-inter mt-3 uppercase tracking-wider">
                        {{ $articles->total() }} கட்டுரைகள்
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════
         ARTICLES
    ═══════════════════════════════════════════════ --}}
    <div class="max-w-7xl mx-auto px-4 py-10">
        @if($articles->isEmpty())
        <div class="text-center py-24">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#F3EDE5] dark:bg-[#1E2D45] mb-5">
                <svg class="w-8 h-8 text-[#9CA3AF]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <p class="text-lg text-[#6B7280] dark:text-[#9CA3AF] font-tamil">இந்த பிரிவில் கட்டுரைகள் இல்லை.</p>
        </div>
        @else

        {{-- First article — large feature --}}
        @php $first = $articles->first(); $rest = $articles->slice(1); @endphp

        <div class="mb-10">
            <article class="group grid grid-cols-1 md:grid-cols-2 gap-0 rounded-2xl overflow-hidden bg-white dark:bg-[#0F1E35] border border-[#E8E4DE] dark:border-[#1A2E4A] shadow-sm hover:shadow-xl transition-shadow">
                @if($first->getFirstMediaUrl('featured_image'))
                <a href="{{ route('articles.show', $first->slug) }}" class="block overflow-hidden md:h-80">
                    <img src="{{ $first->getFirstMediaUrl('featured_image') }}"
                         alt="{{ $first->title }}"
                         class="w-full h-72 md:h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </a>
                @else
                <div class="h-72 md:h-full flex items-center justify-center"
                     style="background: linear-gradient(135deg, {{ $this->category->color }}30, {{ $this->category->color }}10)">
                    <span class="font-tamil-serif font-black text-5xl opacity-20" style="color: {{ $this->category->color }}">த</span>
                </div>
                @endif

                <div class="p-8 flex flex-col justify-center">
                    <span class="inline-block text-xs font-bold uppercase tracking-wider px-3 py-1 rounded mb-4 self-start font-inter"
                          style="background-color: {{ $this->category->color }}18; color: {{ $this->category->color }}">
                        {{ $this->category->name }}
                    </span>
                    <h2 class="text-2xl md:text-3xl font-tamil-serif font-black leading-tight mb-4 group-hover:text-[#8B0000] dark:group-hover:text-[#C41E3A] transition-colors">
                        <a href="{{ route('articles.show', $first->slug) }}">{{ $first->title }}</a>
                    </h2>
                    @if($first->excerpt)
                    <p class="text-[#6B7280] dark:text-[#9CA3AF] leading-relaxed font-tamil line-clamp-3 mb-6">
                        {{ $first->excerpt }}
                    </p>
                    @endif
                    <div class="flex items-center gap-4 text-sm text-[#9CA3AF] font-inter">
                        <span>{{ $first->author->name ?? '' }}</span>
                        @if($first->published_at)
                        <span>{{ $first->published_at->locale('ta')->isoFormat('D MMM YYYY') }}</span>
                        @endif
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $first->reading_time }} நிமிடம்
                        </span>
                    </div>
                </div>
            </article>
        </div>

        {{-- Between Articles Ad --}}
        <div class="mb-8">
            <x-ad-slot ad-slot="between_articles" class="flex justify-center" />
        </div>

        {{-- Rest — 3 column grid --}}
        @if($rest->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($rest as $article)
            <x-article-card :article="$article" />
            @endforeach
        </div>
        @endif

        {{-- Pagination --}}
        @if($articles->hasPages())
        <div class="mt-12 flex justify-center">
            <div class="inline-flex items-center gap-1 rounded-xl bg-white dark:bg-[#0F1E35] border border-[#E8E4DE] dark:border-[#1A2E4A] shadow-sm px-2 py-2">
                {{ $articles->links() }}
            </div>
        </div>
        @endif

        @endif
    </div>
</div>
