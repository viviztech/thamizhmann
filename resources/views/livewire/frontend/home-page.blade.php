<div>

    {{-- ═══════════════════════════════════════════════
         BREAKING / TICKER
    ═══════════════════════════════════════════════ --}}
    @if($trendingArticles->isNotEmpty())
    <div class="bg-[#8B0000] text-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center h-9 overflow-hidden">
                <span class="flex-shrink-0 bg-[#FF6B00] text-white text-xs font-bold px-3 py-1 uppercase tracking-wider font-inter mr-4">
                    பிரபலம்
                </span>
                <div class="overflow-hidden flex-1" x-data="{ idx: 0 }" x-init="setInterval(() => idx = (idx + 1) % {{ $trendingArticles->count() }}, 4000)">
                    @foreach($trendingArticles as $i => $t)
                    <a href="{{ route('articles.show', $t->slug) }}"
                       class="block text-sm font-tamil text-white/90 hover:text-white transition-all"
                       x-show="idx === {{ $i }}"
                       x-transition:enter="transition ease-out duration-500"
                       x-transition:enter-start="opacity-0 translate-y-2"
                       x-transition:enter-end="opacity-100 translate-y-0">
                        {{ $t->title }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ═══════════════════════════════════════════════
         HERO — LATEST ISSUE BANNER
    ═══════════════════════════════════════════════ --}}
    @if($latestIssue)
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-[#0A1628] via-[#0D1F3C] to-[#8B0000]"></div>
        {{-- background texture --}}
        <div class="absolute inset-0 opacity-5"
             style="background-image: url(\"data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E\")">
        </div>
        <div class="relative max-w-7xl mx-auto px-4 py-10 md:py-16">
            <div class="flex flex-col md:flex-row items-center gap-10">
                {{-- Cover --}}
                <div class="flex-shrink-0 relative">
                    @if($latestIssue->getFirstMediaUrl('cover_image'))
                    <div class="relative">
                        <div class="absolute -inset-2 bg-gradient-to-br from-[#FF6B00] to-[#C4A44B] rounded-xl opacity-60 blur-sm"></div>
                        <img src="{{ $latestIssue->getFirstMediaUrl('cover_image') }}"
                             alt="{{ $latestIssue->title }}"
                             class="relative h-80 w-56 object-cover rounded-lg shadow-2xl">
                    </div>
                    @endif
                </div>
                {{-- Info --}}
                <div class="flex-1 text-white">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="bg-[#FF6B00] text-white text-xs font-bold px-3 py-1 rounded uppercase tracking-wider font-inter">
                            புதிய இதழ்
                        </span>
                        <span class="text-white/50 text-sm font-inter">
                            {{ $latestIssue->month_name }} {{ $latestIssue->year }}
                            @if($latestIssue->issue_number) · இதழ் {{ $latestIssue->issue_number }} @endif
                        </span>
                    </div>
                    <h1 class="text-4xl md:text-6xl font-tamil-serif font-black leading-tight mb-4 text-white">
                        {{ $latestIssue->title }}
                    </h1>
                    @if($latestIssue->description)
                    <p class="text-white/65 font-tamil text-lg leading-relaxed mb-7 max-w-xl line-clamp-3">
                        {{ $latestIssue->description }}
                    </p>
                    @endif
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('issues.show', $latestIssue->slug) }}"
                           class="inline-flex items-center gap-2 bg-white text-[#8B0000] font-bold px-6 py-3 rounded-lg hover:bg-[#FFF5F5] transition-all shadow-lg text-sm font-tamil">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            படிக்க / பதிவிறக்க
                        </a>
                        <a href="{{ route('issues.index') }}"
                           class="inline-flex items-center gap-2 border-2 border-white/30 text-white font-semibold px-6 py-3 rounded-lg hover:border-white/60 hover:bg-white/10 transition-all text-sm font-tamil">
                            அனைத்து இதழ்கள்
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Header Banner Ad (Leaderboard) --}}
    <div class="max-w-7xl mx-auto px-4 pt-6">
        <x-ad-slot ad-slot="header_banner" class="flex justify-center" />
    </div>

    {{-- ═══════════════════════════════════════════════
         MAIN CONTENT GRID
    ═══════════════════════════════════════════════ --}}
    <section class="max-w-7xl mx-auto px-4 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            {{-- LEFT: Featured Article (large) --}}
            @if($featuredArticle)
            <div class="lg:col-span-7">
                <div class="flex items-center gap-2 mb-5">
                    <span class="w-3 h-3 bg-[#8B0000] rounded-sm rotate-45"></span>
                    <h2 class="text-xs font-bold uppercase tracking-widest text-[#8B0000] dark:text-[#C41E3A] font-inter">சிறப்பு கட்டுரை</h2>
                </div>
                <article class="group relative overflow-hidden rounded-2xl bg-white dark:bg-[#0F1E35] shadow-sm hover:shadow-xl transition-all duration-300 border border-[#E8E4DE]/60 dark:border-[#1A2E4A]">
                    @if($featuredArticle->getFirstMediaUrl('featured_image'))
                    <a href="{{ route('articles.show', $featuredArticle->slug) }}" class="block overflow-hidden">
                        <img src="{{ $featuredArticle->getFirstMediaUrl('featured_image') }}"
                             alt="{{ $featuredArticle->title }}"
                             class="w-full h-96 object-cover group-hover:scale-105 transition-transform duration-500">
                    </a>
                    @else
                    <div class="w-full h-96 bg-gradient-to-br from-[#8B0000] to-[#C41E3A] flex items-center justify-center">
                        <span class="text-white font-tamil-serif text-4xl font-black opacity-20">தமிழ்மண்</span>
                    </div>
                    @endif
                    <div class="p-7">
                        <div class="flex items-center gap-3 mb-4">
                            @if($featuredArticle->category)
                            <a href="{{ route('category.show', $featuredArticle->category->slug) }}"
                               class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded font-inter"
                               style="background-color: {{ $featuredArticle->category->color }}18; color: {{ $featuredArticle->category->color }};">
                                {{ $featuredArticle->category->name }}
                            </a>
                            @endif
                            @if($featuredArticle->is_cover_story)
                            <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded bg-[#FF6B00]/15 text-[#FF6B00] font-inter">
                                முன்பக்கக் கதை
                            </span>
                            @endif
                        </div>
                        <h3 class="text-3xl md:text-4xl font-tamil-serif font-black leading-tight mb-4 group-hover:text-[#8B0000] dark:group-hover:text-[#C41E3A] transition-colors">
                            <a href="{{ route('articles.show', $featuredArticle->slug) }}">{{ $featuredArticle->title }}</a>
                        </h3>
                        @if($featuredArticle->excerpt)
                        <p class="text-[#6B7280] dark:text-[#9CA3AF] leading-relaxed font-tamil text-base line-clamp-3 mb-5">
                            {{ $featuredArticle->excerpt }}
                        </p>
                        @endif
                        <div class="flex items-center justify-between pt-4 border-t border-[#E8E4DE] dark:border-[#1A2E4A]">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-[#8B0000]/10 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-[#8B0000]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-semibold font-inter text-[#374151] dark:text-[#D1D5DB]">
                                    {{ $featuredArticle->author->name ?? 'தமிழ்மண்' }}
                                </span>
                            </div>
                            <div class="flex items-center gap-4 text-xs text-[#9CA3AF] font-inter">
                                @if($featuredArticle->published_at)
                                <span>{{ $featuredArticle->published_at->locale('ta')->isoFormat('D MMM YYYY') }}</span>
                                @endif
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $featuredArticle->reading_time }} நிமிடம்
                                </span>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
            @endif

            {{-- RIGHT: Stacked articles + trending --}}
            <div class="lg:col-span-5 flex flex-col gap-8">

                {{-- Recent Articles --}}
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-[#8B0000] rounded-sm rotate-45"></span>
                            <h2 class="text-xs font-bold uppercase tracking-widest text-[#8B0000] dark:text-[#C41E3A] font-inter">சமீபத்திய கட்டுரைகள்</h2>
                        </div>
                    </div>
                    <div class="space-y-1">
                        @foreach($recentArticles->take(4) as $article)
                        <a href="{{ route('articles.show', $article->slug) }}"
                           class="flex gap-4 p-4 rounded-xl hover:bg-[#F9F6F2] dark:hover:bg-[#0F1E35] transition-colors group border border-transparent hover:border-[#E8E4DE] dark:hover:border-[#1A2E4A]">
                            @if($article->getFirstMediaUrl('featured_image'))
                            <img src="{{ $article->getFirstMediaUrl('featured_image') }}"
                                 alt="{{ $article->title }}"
                                 class="w-24 h-18 min-w-[6rem] h-[4.5rem] object-cover rounded-lg flex-shrink-0">
                            @else
                            <div class="w-24 min-w-[6rem] h-[4.5rem] rounded-lg flex-shrink-0 flex items-center justify-center"
                                 style="background-color: {{ $article->category?->color ?? '#8B0000' }}18">
                                <span class="font-tamil-serif font-black text-xl opacity-30"
                                      style="color: {{ $article->category?->color ?? '#8B0000' }}">த</span>
                            </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                @if($article->category)
                                <span class="text-xs font-bold font-inter" style="color: {{ $article->category->color }}">
                                    {{ $article->category->name }}
                                </span>
                                @endif
                                <h4 class="text-sm font-bold font-tamil leading-snug mt-0.5 line-clamp-2 group-hover:text-[#8B0000] dark:group-hover:text-[#C41E3A] transition-colors">
                                    {{ $article->title }}
                                </h4>
                                <p class="text-xs text-[#9CA3AF] font-inter mt-1.5">
                                    {{ $article->published_at?->locale('ta')->isoFormat('D MMM') }}
                                    · {{ $article->reading_time }} நிமிடம்
                                </p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>

                {{-- Sidebar Top Ad --}}
                <x-ad-slot ad-slot="sidebar_top" />

                {{-- Divider --}}
                <div class="border-t-2 border-[#F3EDE5] dark:border-[#1E2D45]"></div>

                {{-- Trending --}}
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-3 h-3 bg-[#FF6B00] rounded-sm rotate-45"></span>
                        <h2 class="text-xs font-bold uppercase tracking-widest text-[#FF6B00] font-inter">அதிகம் படிக்கப்பட்டவை</h2>
                    </div>
                    <ol class="space-y-4">
                        @foreach($trendingArticles as $i => $article)
                        <li class="flex items-start gap-4">
                            <span class="text-3xl font-black leading-none flex-shrink-0 font-inter"
                                  style="color: {{ ['#8B0000','#B22222','#C41E3A','#D4566A','#E88A99'][$i] ?? '#E8E4DE' }}">
                                {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <div class="flex-1 min-w-0">
                                @if($article->category)
                                <span class="text-xs font-bold font-inter" style="color: {{ $article->category->color }}">
                                    {{ $article->category->name }}
                                </span>
                                @endif
                                <h4 class="text-sm font-bold font-tamil leading-snug mt-0.5 line-clamp-2">
                                    <a href="{{ route('articles.show', $article->slug) }}"
                                       class="hover:text-[#8B0000] dark:hover:text-[#C41E3A] transition-colors">
                                        {{ $article->title }}
                                    </a>
                                </h4>
                                <p class="text-xs text-[#9CA3AF] font-inter mt-1">
                                    {{ number_format($article->view_count) }} பார்வைகள்
                                </p>
                            </div>
                        </li>
                        @endforeach
                    </ol>
                </div>

                {{-- Sidebar Bottom Ad --}}
                <x-ad-slot ad-slot="sidebar_bottom" />

            </div>

        </div>
    </section>

    {{-- ═══════════════════════════════════════════════
         SECTION DIVIDER
    ═══════════════════════════════════════════════ --}}
    <div class="max-w-7xl mx-auto px-4">
        <div class="border-t-2 border-[#8B0000]/10 dark:border-[#8B0000]/20"></div>
    </div>

    {{-- ═══════════════════════════════════════════════
         MORE ARTICLES — 3 COLUMN GRID
    ═══════════════════════════════════════════════ --}}
    @if($recentArticles->count() > 3)
    <section class="max-w-7xl mx-auto px-4 py-10">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 bg-[#8B0000] rounded-sm rotate-45"></span>
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#8B0000] dark:text-[#C41E3A] font-inter">மேலும் கட்டுரைகள்</h2>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($recentArticles->slice(3) as $loop_article)
            <x-article-card :article="$loop_article" />
            @if($loop->iteration === 3)
            </div>
            {{-- Between Articles Ad (full width) --}}
            <div class="my-4">
                <x-ad-slot ad-slot="between_articles" class="flex justify-center" />
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @endif
            @endforeach
        </div>
    </section>
    @endif

    {{-- ═══════════════════════════════════════════════
         NEWSLETTER BANNER
    ═══════════════════════════════════════════════ --}}
    <section class="bg-gradient-to-r from-[#8B0000] via-[#A00000] to-[#8B0000] relative overflow-hidden">
        <div class="absolute inset-0 opacity-10"
             style="background-image: url(\"data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='1' fill-rule='evenodd'%3E%3Cpath d='M0 40L40 0H20L0 20M40 40V20L20 40'/%3E%3C/g%3E%3C/svg%3E\")">
        </div>
        <div class="relative max-w-3xl mx-auto px-4 py-14 text-center text-white">
            <span class="inline-block bg-white/15 text-white text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-wider font-inter mb-4">
                சந்தா
            </span>
            <h2 class="text-3xl md:text-4xl font-tamil-serif font-black mb-3">
                புதிய கட்டுரைகளை தவறாதீர்கள்
            </h2>
            <p class="text-white/70 font-tamil text-lg mb-8">
                மின்னஞ்சலில் புதிய இதழ் மற்றும் கட்டுரை அறிவிப்புகள் பெறுங்கள்
            </p>
            <livewire:frontend.newsletter-signup />
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════
         PAST ISSUES
    ═══════════════════════════════════════════════ --}}
    @if($pastIssues->isNotEmpty())
    <section class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex items-center justify-between mb-7">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 bg-[#8B0000] rounded-sm rotate-45"></span>
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#8B0000] dark:text-[#C41E3A] font-inter">கடந்த இதழ்கள்</h2>
            </div>
            <a href="{{ route('issues.index') }}"
               class="text-xs font-bold text-[#8B0000] dark:text-[#C41E3A] hover:underline font-inter uppercase tracking-wider">
                அனைத்தும் →
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
            @foreach($pastIssues as $issue)
            <a href="{{ route('issues.show', $issue->slug) }}" class="group">
                <div class="relative overflow-hidden rounded-xl shadow-sm group-hover:shadow-lg transition-shadow">
                    @if($issue->getFirstMediaUrl('cover_image'))
                    <img src="{{ $issue->getFirstMediaUrl('cover_image') }}"
                         alt="{{ $issue->title }}"
                         class="w-full aspect-[3/4] object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                    <div class="w-full aspect-[3/4] bg-gradient-to-br from-[#8B0000] to-[#C41E3A] flex items-center justify-center">
                        <span class="text-white font-tamil-serif font-black text-sm text-center px-2">{{ $issue->title }}</span>
                    </div>
                    @endif
                    <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/80 to-transparent p-3">
                        <p class="text-white text-xs font-bold font-tamil line-clamp-1">{{ $issue->title }}</p>
                        <p class="text-white/60 text-xs font-inter">{{ $issue->month_name }} {{ $issue->year }}</p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif

</div>
