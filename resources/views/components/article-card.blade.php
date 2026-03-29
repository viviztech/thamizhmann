@props(['article', 'size' => 'normal'])

<article class="group bg-white dark:bg-[#111111] rounded-2xl overflow-hidden border border-[#E8E4DE] dark:border-[#2A2A2A] hover:border-[#D1C8BF] dark:hover:border-[#3A3A3A] hover:shadow-lg transition-all duration-300 flex flex-col">

    {{-- Thumbnail --}}
    <a href="{{ route('articles.show', $article->slug) }}" class="block overflow-hidden flex-shrink-0">
        @if($article->getFirstMediaUrl('featured_image'))
        <img src="{{ $article->getFirstMediaUrl('featured_image') }}"
             alt="{{ $article->title }}"
             class="{{ $size === 'large' ? 'h-64' : 'h-48' }} w-full object-cover group-hover:scale-105 transition-transform duration-500"
             loading="lazy">
        @else
        <div class="{{ $size === 'large' ? 'h-64' : 'h-48' }} w-full flex items-center justify-center"
             style="background: linear-gradient(135deg, {{ $article->category?->color ?? '#8B0000' }}20, {{ $article->category?->color ?? '#8B0000' }}08)">
            <span class="font-tamil-serif font-black text-4xl opacity-20"
                  style="color: {{ $article->category?->color ?? '#8B0000' }}">த</span>
        </div>
        @endif
    </a>

    {{-- Content --}}
    <div class="p-5 flex flex-col flex-1">
        {{-- Category --}}
        @if($article->category)
        <a href="{{ route('category.show', $article->category->slug) }}" class="self-start mb-3">
            <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded font-inter"
                  style="background-color: {{ $article->category->color }}18; color: {{ $article->category->color }};">
                {{ $article->category->name }}
            </span>
        </a>
        @endif

        {{-- Title --}}
        <h3 class="{{ $size === 'large' ? 'text-2xl' : 'text-lg' }} font-tamil-serif font-bold leading-snug mb-3 flex-1 group-hover:text-[#8B0000] dark:group-hover:text-[#C41E3A] transition-colors">
            <a href="{{ route('articles.show', $article->slug) }}">
                {{ $article->title }}
            </a>
        </h3>

        {{-- Excerpt --}}
        @if($article->excerpt && $size !== 'small')
        <p class="text-[#6B7280] dark:text-[#9CA3AF] text-sm leading-relaxed mb-4 line-clamp-2 font-tamil">
            {{ $article->excerpt }}
        </p>
        @endif

        {{-- Footer --}}
        <div class="flex items-center justify-between pt-3 border-t border-[#F3EDE5] dark:border-[#1A1A1A] text-xs text-[#9CA3AF] font-inter">
            <span class="font-medium text-[#6B7280] dark:text-[#9CA3AF] truncate max-w-[120px]">{{ $article->author->name ?? '' }}</span>
            <div class="flex items-center gap-3 flex-shrink-0">
                @if($article->published_at)
                <span>{{ $article->published_at->locale('ta')->isoFormat('D MMM') }}</span>
                @endif
                <span class="flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $article->reading_time }} நிமிடம்
                </span>
            </div>
        </div>
    </div>
</article>
