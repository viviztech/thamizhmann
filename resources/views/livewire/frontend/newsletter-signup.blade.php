<div>
    @if($subscribed)
    <div class="flex items-center justify-center gap-4 py-4">
        <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <div class="text-left">
            <p class="text-white font-bold font-tamil text-lg">நன்றி! வெற்றிகரமாக சந்தா செய்தீர்கள்.</p>
            <p class="text-white/60 text-sm font-inter">புதிய இதழ் வெளியாகும்போது அறிவிப்பு வரும்.</p>
        </div>
    </div>
    @else
    <form wire:submit="subscribe" class="flex flex-col sm:flex-row gap-3 max-w-lg mx-auto">
        <input
            wire:model="email"
            type="email"
            placeholder="உங்கள் மின்னஞ்சல் முகவரி"
            class="flex-1 px-5 py-3.5 rounded-xl bg-white/10 border-2 border-white/20 text-white placeholder-white/40 focus:outline-none focus:border-white/60 focus:bg-white/15 font-tamil transition-colors"
        >
        <button
            type="submit"
            class="px-7 py-3.5 bg-[#FF6B00] text-white font-bold rounded-xl hover:bg-orange-500 transition-colors whitespace-nowrap font-tamil shadow-lg shadow-orange-900/30 disabled:opacity-60"
            wire:loading.attr="disabled"
        >
            <span wire:loading.remove>சந்தா செய்யுங்கள்</span>
            <span wire:loading class="flex items-center gap-2">
                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                சேர்க்கிறது...
            </span>
        </button>
    </form>
    @if(isset($error) && $error)
    <p class="text-orange-300 text-sm mt-3 text-center font-tamil">{{ $error }}</p>
    @endif
    @error('email')
    <p class="text-orange-300 text-sm mt-3 text-center font-tamil">{{ $message }}</p>
    @enderror
    @endif
</div>
