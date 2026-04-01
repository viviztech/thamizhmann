@props(['adSlot', 'class' => '', 'label' => true])
@php
    use App\Models\Advertisement;

    $ad = Advertisement::forSlot($adSlot)->first();

    // Default size per slot — used for the empty placeholder
    $slotDefaults = [
        'header_banner'    => ['label' => 'Header Banner',    'w' => 728, 'h' => 90],
        'sidebar_top'      => ['label' => 'Sidebar Top',      'w' => 300, 'h' => 250],
        'sidebar_bottom'   => ['label' => 'Sidebar Bottom',   'w' => 300, 'h' => 250],
        'article_inline'   => ['label' => 'Article Inline',   'w' => 728, 'h' => 90],
        'article_after'    => ['label' => 'Article After',    'w' => 728, 'h' => 90],
        'between_articles' => ['label' => 'Between Articles', 'w' => 728, 'h' => 90],
        'footer_banner'    => ['label' => 'Footer Banner',    'w' => 970, 'h' => 90],
    ];

    $default = $slotDefaults[$adSlot] ?? ['label' => $adSlot, 'w' => 300, 'h' => 250];
@endphp

@if($ad)

{{-- ── Active Ad ─────────────────────────────────────────── --}}
<div class="ad-slot ad-slot--{{ $ad->slot }} {{ $class }}" data-ad-id="{{ $ad->id }}">

    @if($label)
    <p class="text-[10px] font-inter uppercase tracking-widest text-[#9CA3AF] text-center mb-1.5">விளம்பரம்</p>
    @endif

    @if($ad->type === 'image' && $ad->image_url)
        @php
            $dims = Advertisement::$sizeDimensions[$ad->size] ?? ['width' => null, 'height' => null];
            $tag  = $ad->url ? 'a' : 'div';
        @endphp
        <{{ $tag }}
            @if($ad->url)
                href="{{ route('ads.click', $ad) }}"
                @if($ad->open_in_new_tab) target="_blank" rel="noopener" @endif
            @endif
            class="block overflow-hidden rounded-lg"
        >
            <img
                src="{{ $ad->image_url }}"
                alt="{{ $ad->alt_text ?? 'விளம்பரம்' }}"
                @if($dims['width'])  width="{{ $dims['width'] }}"  @endif
                @if($dims['height']) height="{{ $dims['height'] }}" @endif
                class="w-full h-auto object-contain"
                loading="lazy"
                onload="fetch('/ads/{{ $ad->id }}/impression', {method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}})"
            >
        </{{ $tag }}>

    @elseif(in_array($ad->type, ['html', 'adsense']) && $ad->html_code)
        <div class="ad-slot__html"
             x-init="fetch('/ads/{{ $ad->id }}/impression', {method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}})">
            {!! $ad->html_code !!}
        </div>
    @endif

</div>

@else

{{-- ── Empty Placeholder ─────────────────────────────────── --}}
<div class="ad-slot ad-slot--empty {{ $class }}" style="max-width: {{ $default['w'] }}px;">
    <p class="text-[10px] font-inter uppercase tracking-widest text-[#9CA3AF] text-center mb-1.5">விளம்பரம்</p>
    <div class="flex flex-col items-center justify-center gap-1.5 rounded-lg border-2 border-dashed border-[#E8E4DE] dark:border-[#1A2E4A] bg-[#F9F6F2] dark:bg-[#0F1E35]"
         style="width: 100%; height: {{ $default['h'] }}px;">
        <svg class="w-5 h-5 text-[#D1D5DB] dark:text-[#1E3A5F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span class="text-[11px] font-inter text-[#9CA3AF] dark:text-[#4B5563]">{{ $default['label'] }}</span>
        <span class="text-[10px] font-inter text-[#C4B9AE] dark:text-[#1E3A5F]">{{ $default['w'] }} × {{ $default['h'] }} px</span>
    </div>
</div>

@endif
