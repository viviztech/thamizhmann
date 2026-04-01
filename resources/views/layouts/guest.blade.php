<!DOCTYPE html>
<html lang="ta" x-data="{ dark: $persist(false) }" :class="{ 'dark': dark }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#8B0000">

    <title>{{ config('app.name', 'தமிழ்மண்') }}</title>

    <!-- Tamil Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Tamil:opsz,wght@8..80,400;8..80,600;8..80,700;8..80,900&family=Noto+Sans+Tamil:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-[#FFFDF7] dark:bg-[#071020] text-[#1E2D45] dark:text-[#F0EBE0] font-tamil antialiased">

    {{-- Top bar --}}
    <div class="bg-[#0A1628] dark:bg-[#060E1C] text-white/70 text-xs border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 h-9 flex items-center justify-between">
            <span class="font-inter text-white/50">
                {{ now()->locale('ta')->isoFormat('dddd, D MMMM YYYY') }}
            </span>
            <button @click="dark = !dark" class="p-1.5 rounded hover:text-white transition-colors">
                <svg x-show="!dark" class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
                <svg x-show="dark" class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Header --}}
    <header class="bg-[#FFFDF7] dark:bg-[#071020] border-b border-[#E8E4DE] dark:border-[#1E2D45] shadow-sm">
        <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-baseline gap-2 group">
                <span class="text-3xl font-tamil-serif font-black text-[#8B0000] dark:text-[#C41E3A] leading-none group-hover:text-[#A00000] transition-colors">
                    தமிழ்மண்
                </span>
                <span class="hidden sm:block text-[10px] text-[#9CA3AF] dark:text-[#6B7280] tracking-[0.2em] uppercase font-inter font-medium border-l border-[#E8E4DE] dark:border-[#1A2E4A] pl-2 self-center">
                    MONTHLY
                </span>
            </a>
            <a href="{{ route('home') }}"
               class="text-sm font-tamil text-[#6B7280] hover:text-[#8B0000] dark:hover:text-[#C41E3A] transition-colors flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                முகப்பு
            </a>
        </div>
    </header>

    {{-- Main --}}
    <main class="min-h-[calc(100vh-9rem)] flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">

            {{-- Card --}}
            <div class="bg-white dark:bg-[#0F1E35] rounded-2xl shadow-sm border border-[#E8E4DE] dark:border-[#1A2E4A] overflow-hidden">

                {{-- Card header --}}
                <div class="bg-linear-to-br from-[#0A1628] via-[#0D1F3C] to-[#8B0000] px-8 py-8 text-center relative overflow-hidden">
                    <div class="absolute inset-0 opacity-5"
                         style="background-image: url(\"data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E\")">
                    </div>
                    <div class="relative">
                        <h1 class="text-4xl font-tamil-serif font-black text-white leading-none">தமிழ்மண்</h1>
                        <p class="text-white/50 text-xs font-inter tracking-[0.2em] uppercase mt-2">TAMIL MONTHLY</p>
                    </div>
                </div>

                {{-- Form area --}}
                <div class="px-8 py-8">
                    {{ $slot }}
                </div>
            </div>

        </div>
    </main>

    {{-- Minimal footer --}}
    <div class="bg-[#0A1628] dark:bg-[#060E1C] text-[#4B5563] text-xs font-inter border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 py-4 text-center">
            &copy; {{ date('Y') }} தமிழ்மண். அனைத்து உரிமைகளும் பாதுகாக்கப்பட்டவை.
        </div>
    </div>

    @livewireScripts
</body>
</html>
