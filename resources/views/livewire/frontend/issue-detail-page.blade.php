<div>
    {{-- ═══════════════════════════════════════════════
         ISSUE HERO
    ═══════════════════════════════════════════════ --}}
    <div class="bg-gradient-to-br from-[#0F0F0F] via-[#150000] to-[#1A0000] text-white">
        <div class="max-w-7xl mx-auto px-4 py-14">
            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-1.5 text-xs text-white/40 font-inter mb-7">
                <a href="{{ route('home') }}" class="hover:text-white/70 transition-colors">முகப்பு</a>
                <span>/</span>
                <a href="{{ route('issues.index') }}" class="hover:text-white/70 transition-colors">இதழ்கள்</a>
                <span>/</span>
                <span class="text-white/60 truncate max-w-[200px]">{{ $this->issue->title }}</span>
            </nav>

            <div class="flex flex-col md:flex-row items-start gap-10">
                {{-- Cover --}}
                <div class="flex-shrink-0">
                    <div class="relative">
                        <div class="absolute -inset-3 bg-gradient-to-br from-[#FF6B00]/30 to-[#C4A44B]/20 rounded-2xl blur-md"></div>
                        @if($this->issue->getFirstMediaUrl('cover_image'))
                        <img src="{{ $this->issue->getFirstMediaUrl('cover_image') }}"
                             alt="{{ $this->issue->title }}"
                             class="relative w-52 rounded-xl shadow-2xl">
                        @else
                        <div class="relative w-52 aspect-[2/3] bg-gradient-to-br from-[#8B0000] to-[#C41E3A] rounded-xl flex items-center justify-center shadow-2xl">
                            <span class="text-white font-tamil-serif font-black text-xl text-center px-4">{{ $this->issue->title }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    {{-- Badges --}}
                    <div class="flex flex-wrap items-center gap-2 mb-5">
                        <span class="bg-[#FF6B00] text-white text-xs font-bold px-3 py-1 rounded uppercase tracking-wider font-inter">
                            {{ $this->issue->month_name }} {{ $this->issue->year }}
                        </span>
                        @if($this->issue->volume_number)
                        <span class="bg-white/10 text-white/70 text-xs font-inter px-3 py-1 rounded uppercase tracking-wider">
                            தொகுதி {{ $this->issue->volume_number }}
                        </span>
                        @endif
                        @if($this->issue->issue_number)
                        <span class="bg-white/10 text-white/70 text-xs font-inter px-3 py-1 rounded uppercase tracking-wider">
                            இதழ் {{ $this->issue->issue_number }}
                        </span>
                        @endif
                    </div>

                    <h1 class="text-3xl md:text-5xl font-tamil-serif font-black leading-tight mb-5">
                        {{ $this->issue->title }}
                    </h1>

                    @if($this->issue->description)
                    <p class="text-white/60 font-tamil text-base leading-relaxed mb-7 max-w-2xl">
                        {{ $this->issue->description }}
                    </p>
                    @endif

                    {{-- Actions --}}
                    <div class="flex flex-wrap items-center gap-3">
                        @if($this->issue->getFirstMediaUrl('pdf') || $this->issue->pdf_path)
                        <button wire:click="downloadPdf"
                                class="inline-flex items-center gap-2 bg-[#FF6B00] hover:bg-orange-500 text-white font-bold px-7 py-3.5 rounded-xl transition-colors shadow-lg shadow-orange-900/30 font-tamil text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            PDF பதிவிறக்க
                        </button>
                        @endif
                        <a href="{{ route('issues.index') }}"
                           class="inline-flex items-center gap-2 border-2 border-white/20 text-white/70 hover:text-white hover:border-white/40 font-semibold px-6 py-3.5 rounded-xl transition-colors text-sm font-tamil">
                            ← அனைத்து இதழ்கள்
                        </a>
                    </div>

                    @if($this->issue->downloads_count > 0)
                    <p class="text-white/30 text-xs font-inter mt-4">
                        {{ number_format($this->issue->downloads_count) }} பதிவிறக்கங்கள்
                    </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════
         ARTICLES IN THIS ISSUE
    ═══════════════════════════════════════════════ --}}
    @if($this->issue->articles->isNotEmpty())
    <section class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex items-center gap-2 mb-8">
            <span class="w-3 h-3 bg-[#8B0000] rounded-sm rotate-45"></span>
            <h2 class="text-xs font-bold uppercase tracking-widest text-[#8B0000] dark:text-[#C41E3A] font-inter">
                இந்த இதழில் — {{ $this->issue->articles->count() }} கட்டுரைகள்
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($this->issue->articles as $article)
            <a href="{{ route('articles.show', $article->slug) }}"
               class="group flex gap-4 p-4 rounded-xl bg-white dark:bg-[#111111] border border-[#E8E4DE] dark:border-[#2A2A2A] hover:border-[#8B0000] dark:hover:border-[#C41E3A] hover:shadow-md transition-all">
                @if($article->getFirstMediaUrl('featured_image'))
                <img src="{{ $article->getFirstMediaUrl('featured_image') }}"
                     alt="{{ $article->title }}"
                     class="w-20 h-[4.5rem] object-cover rounded-lg flex-shrink-0">
                @else
                <div class="w-20 h-[4.5rem] rounded-lg flex-shrink-0 flex items-center justify-center"
                     style="background-color: {{ $article->category?->color ?? '#8B0000' }}18">
                    <span class="font-tamil-serif font-black text-xl opacity-30"
                          style="color: {{ $article->category?->color ?? '#8B0000' }}">த</span>
                </div>
                @endif
                <div class="flex-1 min-w-0">
                    @if($article->category)
                    <span class="text-xs font-bold font-inter block" style="color: {{ $article->category->color }}">
                        {{ $article->category->name }}
                    </span>
                    @endif
                    <h3 class="text-sm font-bold font-tamil leading-snug mt-0.5 line-clamp-2 group-hover:text-[#8B0000] dark:group-hover:text-[#C41E3A] transition-colors">
                        {{ $article->title }}
                    </h3>
                    <p class="text-xs text-[#9CA3AF] font-inter mt-1.5">
                        {{ $article->reading_time }} நிமிட வாசிப்பு
                    </p>
                </div>
                <div class="flex-shrink-0 text-[#9CA3AF] group-hover:text-[#8B0000] dark:group-hover:text-[#C41E3A] transition-colors self-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif

</div>
