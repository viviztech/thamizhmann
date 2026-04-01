<div>
    {{-- ═══════════════════════════════════════════════
         ARTICLE HERO WITH IMAGE
    ═══════════════════════════════════════════════ --}}
    <div class="relative">
        @if($this->article->getFirstMediaUrl('featured_image'))
        {{-- Full-bleed image with gradient overlay --}}
        <div class="relative h-[28rem] md:h-[36rem] overflow-hidden">
            <img src="{{ $this->article->getFirstMediaUrl('featured_image') }}"
                 alt="{{ $this->article->title }}"
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0A1628] via-[#0A1628]/60 to-transparent"></div>

            {{-- Breadcrumb inside hero --}}
            <div class="absolute top-6 left-0 right-0 px-4">
                <div class="max-w-4xl mx-auto">
                    <nav class="flex items-center gap-1.5 text-xs text-white/60 font-inter">
                        <a href="{{ route('home') }}" class="hover:text-white transition-colors">முகப்பு</a>
                        <span>/</span>
                        @if($this->article->category)
                        <a href="{{ route('category.show', $this->article->category->slug) }}" class="hover:text-white transition-colors">
                            {{ $this->article->category->name }}
                        </a>
                        <span>/</span>
                        @endif
                        <span class="text-white/40 truncate max-w-[200px]">{{ Str::limit($this->article->title, 40) }}</span>
                    </nav>
                </div>
            </div>

            {{-- Title over image --}}
            <div class="absolute bottom-0 left-0 right-0 px-4 pb-8">
                <div class="max-w-4xl mx-auto">
                    {{-- Category badges --}}
                    <div class="flex flex-wrap items-center gap-2 mb-4">
                        @if($this->article->category)
                        <a href="{{ route('category.show', $this->article->category->slug) }}">
                            <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded font-inter text-white"
                                  style="background-color: {{ $this->article->category->color }};">
                                {{ $this->article->category->name }}
                            </span>
                        </a>
                        @endif
                        @if($this->article->is_cover_story)
                        <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded bg-[#FF6B00] text-white font-inter">
                            முன்பக்கக் கதை
                        </span>
                        @endif
                    </div>
                    <h1 class="text-3xl md:text-5xl font-tamil-serif font-black leading-tight text-white drop-shadow-lg">
                        {{ $this->article->title }}
                    </h1>
                </div>
            </div>
        </div>
        @else
        {{-- No image — maroon header --}}
        <div class="bg-gradient-to-br from-[#0A1628] to-[#0D1F3C] py-16 px-4">
            <div class="max-w-4xl mx-auto">
                <nav class="flex items-center gap-1.5 text-xs text-white/50 font-inter mb-6">
                    <a href="{{ route('home') }}" class="hover:text-white">முகப்பு</a>
                    <span>/</span>
                    @if($this->article->category)
                    <a href="{{ route('category.show', $this->article->category->slug) }}" class="hover:text-white">
                        {{ $this->article->category->name }}
                    </a>
                    <span>/</span>
                    @endif
                    <span class="text-white/30 truncate max-w-[200px]">{{ Str::limit($this->article->title, 40) }}</span>
                </nav>
                <div class="flex flex-wrap items-center gap-2 mb-5">
                    @if($this->article->category)
                    <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded font-inter text-white"
                          style="background-color: {{ $this->article->category->color }};">
                        {{ $this->article->category->name }}
                    </span>
                    @endif
                </div>
                <h1 class="text-4xl md:text-5xl font-tamil-serif font-black text-white leading-tight">
                    {{ $this->article->title }}
                </h1>
            </div>
        </div>
        @endif
    </div>

    {{-- ═══════════════════════════════════════════════
         ARTICLE BODY
    ═══════════════════════════════════════════════ --}}
    <div class="max-w-4xl mx-auto px-4">

        {{-- Meta bar --}}
        <div class="flex flex-wrap items-center gap-x-6 gap-y-2 py-5 border-b border-[#E8E4DE] dark:border-[#1A2E4A]">
            @if($this->article->author)
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-[#8B0000]/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-[#8B0000]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <span class="text-sm font-semibold font-inter text-[#374151] dark:text-[#D1D5DB]">{{ $this->article->author->name }}</span>
            </div>
            @endif

            @if($this->article->published_at)
            <div class="flex items-center gap-1.5 text-sm text-[#6B7280] dark:text-[#9CA3AF] font-inter">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ $this->article->published_at->locale('ta')->isoFormat('D MMMM YYYY') }}
            </div>
            @endif

            <div class="flex items-center gap-1.5 text-sm text-[#6B7280] dark:text-[#9CA3AF] font-inter">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $this->article->reading_time }} நிமிட வாசிப்பு
            </div>

            <div class="flex items-center gap-1.5 text-sm text-[#6B7280] dark:text-[#9CA3AF] font-inter">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                {{ number_format($this->article->view_count) }} பார்வைகள்
            </div>

            {{-- Tags --}}
            @if($this->article->tags->isNotEmpty())
            <div class="flex flex-wrap gap-1.5 ml-auto">
                @foreach($this->article->tags as $tag)
                <span class="text-xs px-2.5 py-1 bg-[#F3EDE5] dark:bg-[#1A2E4A] text-[#6B7280] dark:text-[#9CA3AF] rounded-full font-inter">
                    #{{ $tag->name }}
                </span>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Share strip --}}
        <div class="flex items-center gap-3 py-4 border-b border-[#E8E4DE] dark:border-[#1A2E4A]">
            <span class="text-xs font-bold uppercase tracking-widest text-[#9CA3AF] font-inter mr-1">பகிர்:</span>
            <a href="https://wa.me/?text={{ urlencode($this->article->title . ' — ' . request()->url()) }}"
               target="_blank" rel="noopener"
               class="flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full bg-[#25D366]/10 text-[#25D366] hover:bg-[#25D366]/20 transition-colors font-inter">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                WhatsApp
            </a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
               target="_blank" rel="noopener"
               class="flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full bg-[#1877F2]/10 text-[#1877F2] hover:bg-[#1877F2]/20 transition-colors font-inter">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                </svg>
                Facebook
            </a>
            <a href="https://twitter.com/intent/tweet?text={{ urlencode($this->article->title) }}&url={{ urlencode(request()->url()) }}"
               target="_blank" rel="noopener"
               class="flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full bg-[#060E1C]/10 dark:bg-white/10 text-[#060E1C] dark:text-white hover:bg-[#060E1C]/20 transition-colors font-inter">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.748l7.73-8.835L1.254 2.25H8.08l4.253 5.622zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                </svg>
                X
            </a>
            <button onclick="navigator.clipboard.writeText('{{ request()->url() }}')"
                    class="flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full bg-[#6B7280]/10 text-[#6B7280] hover:bg-[#6B7280]/20 transition-colors font-inter">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                </svg>
                நகலெடு
            </button>
        </div>

        {{-- Excerpt / Pull Quote --}}
        @if($this->article->excerpt)
        <div class="my-8 relative pl-6">
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-[#8B0000] to-[#C4A44B] rounded-full"></div>
            <p class="text-xl md:text-2xl font-tamil-serif italic text-[#374151] dark:text-[#D1D5DB] leading-relaxed">
                {{ $this->article->excerpt }}
            </p>
        </div>
        @endif

        {{-- Inline Ad (before article body) --}}
        <div class="my-6">
            <x-ad-slot ad-slot="article_inline" class="flex justify-center" />
        </div>

        {{-- Article Body --}}
        <div class="article-body prose-tamil max-w-none py-4
                    text-[#1E2D45] dark:text-[#E5E0DA]
                    [&_h2]:text-2xl [&_h2]:font-tamil-serif [&_h2]:font-black [&_h2]:mt-10 [&_h2]:mb-4 [&_h2]:text-[#1E2D45] dark:[&_h2]:text-white [&_h2]:border-l-4 [&_h2]:border-[#8B0000] [&_h2]:pl-4
                    [&_h3]:text-xl [&_h3]:font-tamil-serif [&_h3]:font-bold [&_h3]:mt-8 [&_h3]:mb-3
                    [&_p]:leading-[1.95] [&_p]:mb-5 [&_p]:text-[1.05rem]
                    [&_blockquote]:border-l-4 [&_blockquote]:border-[#C4A44B] [&_blockquote]:pl-5 [&_blockquote]:my-8 [&_blockquote]:italic [&_blockquote]:text-[#6B7280] dark:[&_blockquote]:text-[#9CA3AF]
                    [&_ul]:list-disc [&_ul]:pl-6 [&_ul]:space-y-2 [&_ul]:mb-5
                    [&_ol]:list-decimal [&_ol]:pl-6 [&_ol]:space-y-2 [&_ol]:mb-5
                    [&_a]:text-[#8B0000] dark:[&_a]:text-[#C41E3A] [&_a]:underline [&_a]:decoration-[#8B0000]/30 hover:[&_a]:decoration-[#8B0000]
                    [&_img]:rounded-xl [&_img]:shadow-md [&_img]:my-8
                    [&_strong]:font-bold [&_strong]:text-[#1E2D45] dark:[&_strong]:text-white">
            {!! $this->article->body !!}
        </div>

        {{-- Issue link --}}
        @if($this->article->issue)
        <div class="my-8 flex items-start gap-4 p-5 rounded-2xl bg-gradient-to-r from-[#F9F6F2] to-[#F3EDE5] dark:from-[#0F1E35] dark:to-[#1E2D45] border border-[#E8E4DE] dark:border-[#1A2E4A]">
            <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-[#8B0000]/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-[#8B0000]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#9CA3AF] font-inter mb-1">இதழில் வெளியிடப்பட்டது</p>
                <a href="{{ route('issues.show', $this->article->issue->slug) }}"
                   class="text-base font-bold text-[#8B0000] dark:text-[#C41E3A] hover:underline font-tamil-serif">
                    {{ $this->article->issue->title }}
                </a>
                <p class="text-sm text-[#6B7280] font-inter mt-0.5">
                    {{ $this->article->issue->month_name }} {{ $this->article->issue->year }}
                </p>
            </div>
        </div>
        @endif

        {{-- After Article Ad --}}
        <div class="my-6">
            <x-ad-slot ad-slot="article_after" class="flex justify-center" />
        </div>

        {{-- Bottom share + tags --}}
        <div class="py-8 border-t border-[#E8E4DE] dark:border-[#1A2E4A] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            @if($this->article->tags->isNotEmpty())
            <div class="flex flex-wrap gap-2">
                @foreach($this->article->tags as $tag)
                <span class="text-sm px-4 py-1.5 bg-[#F3EDE5] dark:bg-[#1E2D45] text-[#6B7280] dark:text-[#9CA3AF] rounded-full border border-[#E8E4DE] dark:border-[#1A2E4A] font-inter">
                    #{{ $tag->name }}
                </span>
                @endforeach
            </div>
            @endif
            <a href="{{ route('home') }}"
               class="flex items-center gap-2 text-sm font-semibold text-[#8B0000] dark:text-[#C41E3A] hover:underline font-tamil flex-shrink-0">
                ← முகப்பு பக்கம்
            </a>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════
         RELATED ARTICLES
    ═══════════════════════════════════════════════ --}}
    @if($relatedArticles->isNotEmpty())
    <section class="bg-[#F9F6F2] dark:bg-[#071020] mt-4 py-12">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex items-center gap-2 mb-8">
                <span class="w-3 h-3 bg-[#8B0000] rounded-sm rotate-45"></span>
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#8B0000] dark:text-[#C41E3A] font-inter">தொடர்பான கட்டுரைகள்</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedArticles as $article)
                <x-article-card :article="$article" />
                @endforeach
            </div>
        </div>
    </section>
    @endif

</div>
