@props(['issue'])

<a href="{{ route('issues.show', $issue->slug) }}" class="group block">
    <div class="relative overflow-hidden rounded-xl shadow-sm group-hover:shadow-lg transition-all duration-300">
        {{-- Cover image --}}
        @if($issue->getFirstMediaUrl('cover_image'))
        <img src="{{ $issue->getFirstMediaUrl('cover_image') }}"
             alt="{{ $issue->title }}"
             class="w-full aspect-[3/4] object-cover group-hover:scale-105 transition-transform duration-500"
             loading="lazy">
        @else
        <div class="w-full aspect-[3/4] bg-gradient-to-br from-[#8B0000] to-[#C41E3A] flex items-center justify-center">
            <span class="text-white font-tamil-serif font-black text-sm text-center px-3 leading-snug">
                {{ $issue->title }}
            </span>
        </div>
        @endif

        {{-- Overlay --}}
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-80 group-hover:opacity-90 transition-opacity"></div>

        {{-- Download badge --}}
        @if($issue->pdf_path || $issue->getFirstMediaUrl('pdf'))
        <div class="absolute top-2.5 right-2.5">
            <span class="bg-[#FF6B00] text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider font-inter">
                PDF
            </span>
        </div>
        @endif

        {{-- Info overlay --}}
        <div class="absolute bottom-0 left-0 right-0 p-3">
            <p class="text-white text-sm font-bold font-tamil line-clamp-2 leading-snug">{{ $issue->title }}</p>
            <p class="text-white/60 text-xs font-inter mt-1">
                {{ $issue->month_name }} {{ $issue->year }}
                @if($issue->volume_number) · தொகுதி {{ $issue->volume_number }} @endif
            </p>
        </div>
    </div>
</a>
