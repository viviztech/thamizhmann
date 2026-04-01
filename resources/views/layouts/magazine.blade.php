<!DOCTYPE html>
<html lang="ta" x-data="{ dark: $persist(false), mobileMenu: false, searchOpen: false }" :class="{ 'dark': dark }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#8B0000">

    {!! SEOMeta::generate() !!}
    {!! OpenGraph::generate() !!}
    {!! Twitter::generate() !!}
    {!! JsonLd::generate() !!}

    <!-- PWA -->
    <link rel="manifest" href="/manifest.json">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="தமிழ்மண்">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">

    <!-- Tamil Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Tamil:opsz,wght@8..80,400;8..80,600;8..80,700;8..80,900&family=Noto+Sans+Tamil:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    {{ $head ?? '' }}
</head>
<body class="bg-[#FFFDF7] dark:bg-[#071020] text-[#1E2D45] dark:text-[#F0EBE0] font-tamil antialiased">

    {{-- ═══════════════════════════════════════════════
         TOP BAR
    ═══════════════════════════════════════════════ --}}
    <div class="bg-[#0A1628] dark:bg-[#060E1C] text-white/70 text-xs border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 h-9 flex items-center justify-between">
            <span class="font-inter text-white/50">
                {{ now()->locale('ta')->isoFormat('dddd, D MMMM YYYY') }}
            </span>
            <div class="flex items-center gap-5">
                @auth
                    <a href="{{ route('profile.edit') }}" class="hover:text-white transition-colors">{{ auth()->user()->name }}</a>
                    @if(auth()->user()->isAdmin())
                        <a href="/thamizhmann-admin" class="hover:text-white transition-colors">நிர்வாகம்</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="hover:text-white transition-colors">உள்நுழைவு</a>
                    <a href="{{ route('register') }}" class="hover:text-white transition-colors">பதிவு</a>
                @endauth
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════
         MASTHEAD
    ═══════════════════════════════════════════════ --}}
    <header class="bg-[#FFFDF7] dark:bg-[#071020] border-b border-[#E8E4DE] dark:border-[#1E2D45] sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between h-16">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-baseline gap-2 group flex-shrink-0">
                    <span class="text-3xl font-tamil-serif font-black text-[#8B0000] dark:text-[#C41E3A] leading-none group-hover:text-[#A00000] transition-colors">
                        தமிழ்மண்
                    </span>
                    <span class="hidden sm:block text-[10px] text-[#9CA3AF] dark:text-[#6B7280] tracking-[0.2em] uppercase font-inter font-medium border-l border-[#E8E4DE] dark:border-[#1A2E4A] pl-2 self-center">
                        MONTHLY
                    </span>
                </a>

                {{-- Desktop Nav --}}
                <nav class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}"
                       class="px-3 py-2 text-sm font-semibold rounded-lg hover:bg-[#F3EDE5] dark:hover:bg-[#0F1E35] transition-colors font-tamil {{ request()->routeIs('home') ? 'text-[#8B0000] dark:text-[#C41E3A]' : '' }}">
                        முகப்பு
                    </a>
                    <a href="{{ route('issues.index') }}"
                       class="px-3 py-2 text-sm font-semibold rounded-lg hover:bg-[#F3EDE5] dark:hover:bg-[#0F1E35] transition-colors font-tamil {{ request()->routeIs('issues.*') ? 'text-[#8B0000] dark:text-[#C41E3A]' : '' }}">
                        இதழ்கள்
                    </a>
                    @foreach(\App\Models\Category::active()->take(5)->get() as $cat)
                    <a href="{{ route('category.show', $cat->slug) }}"
                       class="px-3 py-2 text-sm font-semibold rounded-lg hover:bg-[#F3EDE5] dark:hover:bg-[#0F1E35] transition-colors font-tamil whitespace-nowrap"
                       style="{{ request()->routeIs('category.show') && request()->slug === $cat->slug ? 'color: ' . $cat->color : '' }}">
                        {{ $cat->name }}
                    </a>
                    @endforeach
                </nav>

                {{-- Right Controls --}}
                <div class="flex items-center gap-1">
                    {{-- Search --}}
                    <button @click="searchOpen = !searchOpen"
                            :class="searchOpen ? 'bg-[#8B0000] text-white' : 'hover:bg-[#F3EDE5] dark:hover:bg-[#0F1E35]'"
                            class="p-2.5 rounded-lg transition-colors">
                        <svg x-show="!searchOpen" class="h-4.5 w-4.5 h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <svg x-show="searchOpen" class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>

                    {{-- Dark mode --}}
                    <button @click="dark = !dark"
                            class="p-2.5 rounded-lg hover:bg-[#F3EDE5] dark:hover:bg-[#0F1E35] transition-colors">
                        <svg x-show="!dark" class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        <svg x-show="dark" class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707"/>
                        </svg>
                    </button>

                    {{-- Mobile menu --}}
                    <button @click="mobileMenu = !mobileMenu"
                            class="md:hidden p-2.5 rounded-lg hover:bg-[#F3EDE5] dark:hover:bg-[#0F1E35] transition-colors">
                        <svg x-show="!mobileMenu" class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-show="mobileMenu" class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Search Drawer --}}
            <div x-show="searchOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="pb-3">
                <form action="{{ route('search') }}" method="GET" class="flex gap-2">
                    <input type="text" name="q"
                           placeholder="கட்டுரை, தலைப்பு தேடுக..."
                           class="flex-1 px-4 py-2.5 rounded-xl border-2 border-[#E8E4DE] dark:border-[#1A2E4A] bg-white dark:bg-[#0F1E35] focus:outline-none focus:border-[#8B0000] font-tamil text-sm transition-colors"
                           autofocus>
                    <button type="submit"
                            class="px-5 py-2.5 bg-[#8B0000] text-white rounded-xl hover:bg-[#A00000] transition-colors font-tamil text-sm font-semibold">
                        தேடு
                    </button>
                </form>
            </div>

            {{-- Mobile Menu --}}
            <div x-show="mobileMenu"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="md:hidden pb-3 border-t border-[#E8E4DE] dark:border-[#1E2D45] pt-3 mt-1">
                <div class="grid grid-cols-2 gap-1">
                    <a href="{{ route('home') }}" class="px-3 py-2.5 rounded-lg hover:bg-[#F3EDE5] dark:hover:bg-[#0F1E35] font-tamil text-sm font-semibold">முகப்பு</a>
                    <a href="{{ route('issues.index') }}" class="px-3 py-2.5 rounded-lg hover:bg-[#F3EDE5] dark:hover:bg-[#0F1E35] font-tamil text-sm font-semibold">இதழ்கள்</a>
                    @foreach(\App\Models\Category::active()->get() as $cat)
                    <a href="{{ route('category.show', $cat->slug) }}"
                       class="px-3 py-2.5 rounded-lg hover:bg-[#F3EDE5] dark:hover:bg-[#0F1E35] font-tamil text-sm font-semibold">
                        <span class="inline-block w-2 h-2 rounded-full mr-1.5" style="background-color: {{ $cat->color }}"></span>
                        {{ $cat->name }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </header>

    {{-- ═══════════════════════════════════════════════
         MAIN CONTENT
    ═══════════════════════════════════════════════ --}}
    <main>
        {{ $slot }}
    </main>

    {{-- ═══════════════════════════════════════════════
         FOOTER
    ═══════════════════════════════════════════════ --}}
    <footer class="bg-[#0A1628] dark:bg-[#060E1C] text-[#9CA3AF] mt-20">
        {{-- Top footer --}}
        <div class="max-w-7xl mx-auto px-4 py-14">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">

                {{-- Brand --}}
                <div class="md:col-span-4">
                    <span class="text-4xl font-tamil-serif font-black text-[#C41E3A]">தமிழ்மண்</span>
                    <p class="mt-4 text-sm leading-relaxed font-tamil text-[#6B7280]">
                        தமிழர்களின் மாத இதழ். அரசியல், சமூகம், கலை மற்றும் இலக்கியம் பற்றிய ஆழமான கட்டுரைகள்.
                    </p>
                    <div class="flex items-center gap-3 mt-5">
                        <span class="inline-block w-10 h-px bg-[#8B0000]"></span>
                        <span class="text-xs font-inter uppercase tracking-widest text-[#4B5563]">Tamil Monthly</span>
                    </div>
                </div>

                {{-- Categories --}}
                <div class="md:col-span-3 md:col-start-6">
                    <h4 class="text-white font-bold text-sm mb-4 font-inter uppercase tracking-wider">பிரிவுகள்</h4>
                    <ul class="space-y-2.5">
                        @foreach(\App\Models\Category::active()->take(6)->get() as $cat)
                        <li>
                            <a href="{{ route('category.show', $cat->slug) }}"
                               class="text-sm font-tamil hover:text-white transition-colors flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background-color: {{ $cat->color }}"></span>
                                {{ $cat->name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Links --}}
                <div class="md:col-span-3 md:col-start-10">
                    <h4 class="text-white font-bold text-sm mb-4 font-inter uppercase tracking-wider">இணைப்புகள்</h4>
                    <ul class="space-y-2.5">
                        <li>
                            <a href="{{ route('issues.index') }}" class="text-sm font-tamil hover:text-white transition-colors">இதழ்கள்</a>
                        </li>
                        <li>
                            <a href="{{ route('search') }}" class="text-sm font-tamil hover:text-white transition-colors">தேடல்</a>
                        </li>
                        <li>
                            <a href="{{ route('login') }}" class="text-sm font-tamil hover:text-white transition-colors">உள்நுழைவு</a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}" class="text-sm font-tamil hover:text-white transition-colors">பதிவு</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="border-t border-white/5">
            <div class="max-w-7xl mx-auto px-4 py-5 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-xs font-inter text-[#4B5563]">
                    &copy; {{ date('Y') }} தமிழ்மண். அனைத்து உரிமைகளும் பாதுகாக்கப்பட்டவை.
                </p>
                <div class="flex items-center gap-4 text-xs font-inter text-[#4B5563]">
                    <a href="/sitemap.xml" class="hover:text-[#9CA3AF] transition-colors">Sitemap</a>
                    <span>·</span>
                    <a href="/robots.txt" class="hover:text-[#9CA3AF] transition-colors">Robots</a>
                </div>
            </div>
        </div>
    </footer>

    @livewireScripts
    <script src="/js/pwa.js"></script>
</body>
</html>
