<div>
    {{-- ═══════════════════════════════════════════════
         HEADER
    ═══════════════════════════════════════════════ --}}
    <div class="bg-gradient-to-br from-[#0F0F0F] to-[#1A0000] text-white">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <nav class="flex items-center gap-1.5 text-xs text-white/40 font-inter mb-5">
                <a href="{{ route('home') }}" class="hover:text-white/70 transition-colors">முகப்பு</a>
                <span>/</span>
                <span class="text-white/60">இதழ்கள்</span>
            </nav>
            <div class="flex items-end justify-between">
                <div>
                    <h1 class="text-4xl md:text-5xl font-tamil-serif font-black leading-tight mb-2">இதழ்கள்</h1>
                    <p class="text-white/50 font-tamil">தமிழ்மண் மாதாந்திர இதழ் தொகுப்பு</p>
                </div>
                @if($issues->total() > 0)
                <p class="text-sm text-white/40 font-inter hidden sm:block">
                    {{ $issues->total() }} இதழ்கள்
                </p>
                @endif
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════
         YEAR FILTER + GRID
    ═══════════════════════════════════════════════ --}}
    <div class="max-w-7xl mx-auto px-4 py-10">

        {{-- Year tabs --}}
        @if($years->isNotEmpty())
        <div class="flex items-center gap-2 mb-8 overflow-x-auto pb-1">
            <span class="text-xs font-bold uppercase tracking-wider text-[#9CA3AF] font-inter flex-shrink-0 mr-1">ஆண்டு:</span>
            @foreach($years as $year)
            <button class="flex-shrink-0 px-4 py-1.5 rounded-full text-sm font-semibold font-inter border-2 border-[#E8E4DE] dark:border-[#2A2A2A] hover:border-[#8B0000] hover:text-[#8B0000] dark:hover:border-[#C41E3A] dark:hover:text-[#C41E3A] transition-colors">
                {{ $year }}
            </button>
            @endforeach
        </div>
        @endif

        @if($issues->isEmpty())
        <div class="text-center py-24">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#F3EDE5] dark:bg-[#1A1A1A] mb-5">
                <svg class="w-8 h-8 text-[#9CA3AF]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <p class="text-[#6B7280] dark:text-[#9CA3AF] font-tamil text-lg">இதழ்கள் இல்லை.</p>
        </div>
        @else

        {{-- Latest issue — hero --}}
        @php $latest = $issues->first(); $rest = $issues->slice(1); @endphp
        @if($issues->currentPage() === 1)
        <div class="mb-10">
            <a href="{{ route('issues.show', $latest->slug) }}" class="group block">
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0F0F0F] to-[#1A0000] shadow-xl">
                    <div class="flex flex-col md:flex-row">
                        {{-- Cover --}}
                        <div class="md:w-56 flex-shrink-0">
                            @if($latest->getFirstMediaUrl('cover_image'))
                            <img src="{{ $latest->getFirstMediaUrl('cover_image') }}"
                                 alt="{{ $latest->title }}"
                                 class="w-full md:h-full h-64 object-cover object-top md:rounded-l-2xl">
                            @else
                            <div class="w-full h-64 md:h-full bg-gradient-to-br from-[#8B0000] to-[#C41E3A] flex items-center justify-center md:rounded-l-2xl">
                                <span class="text-white font-tamil-serif font-black text-2xl px-4 text-center">{{ $latest->title }}</span>
                            </div>
                            @endif
                        </div>
                        {{-- Info --}}
                        <div class="flex-1 p-8 text-white">
                            <span class="inline-block bg-[#FF6B00] text-white text-xs font-bold px-3 py-1 rounded uppercase tracking-wider font-inter mb-4">
                                புதிய இதழ்
                            </span>
                            <h2 class="text-3xl font-tamil-serif font-black mb-3 group-hover:text-[#FFD0C0] transition-colors">
                                {{ $latest->title }}
                            </h2>
                            <p class="text-white/50 font-inter text-sm mb-3">
                                {{ $latest->month_name }} {{ $latest->year }}
                                @if($latest->volume_number) · தொகுதி {{ $latest->volume_number }} @endif
                                @if($latest->issue_number) · இதழ் {{ $latest->issue_number }} @endif
                            </p>
                            @if($latest->description)
                            <p class="text-white/60 font-tamil line-clamp-2 mb-5">{{ $latest->description }}</p>
                            @endif
                            <span class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors font-tamil">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                படிக்க / பதிவிறக்க
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endif

        {{-- Rest of issues grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5">
            @foreach(($issues->currentPage() === 1 ? $rest : $issues) as $issue)
            <x-issue-card :issue="$issue" />
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($issues->hasPages())
        <div class="mt-12">
            {{ $issues->links() }}
        </div>
        @endif

        @endif
    </div>
</div>
