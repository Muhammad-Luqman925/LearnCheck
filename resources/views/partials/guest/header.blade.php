<header 
    x-data="{ open: false }"
    class="bg-white shadow-sm border-b border-gray-200 fixed top-0 left-0 w-full z-50"
>
    <div class="max-w-6xl mx-auto flex justify-between items-center px-6 py-4">
        
        {{-- 🔹 Logo & Nama --}}
        <a href="{{ route('guest.home') }}" class="flex items-center space-x-2">
            <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="w-7 h-7">
            <span class="font-semibold text-gray-800 text-lg tracking-wide">LearnCheck</span>
        </a>

        {{-- 🔹 Navigasi (Desktop) --}}
        <nav class="hidden md:flex items-center space-x-6 text-sm font-medium">
            {{-- Beranda --}}
            <a href="{{ route('guest.home') }}"
               class="@if(Route::is('guest.home'))
                        bg-[#2A8E9E] text-white px-3 py-1 rounded-md
                    @else
                        text-gray-700 hover:text-[#2A8E9E]
                    @endif transition">
                Beranda
            </a>

            {{-- Tentang --}}
            <a href="{{ route('guest.about') }}"
               class="@if(Route::is('guest.about'))
                        bg-[#2A8E9E] text-white px-3 py-1 rounded-md
                    @else
                        text-gray-700 hover:text-[#2A8E9E]
                    @endif transition">
                Tentang
            </a>

            {{-- Masuk --}}
            <a href="{{ route('filament.admin.auth.login') }}" target="_blank"
            class="@if(request()->routeIs('filament.admin.auth.login'))
                        bg-[#2A8E9E] text-white px-3 py-1 rounded-md
                    @else
                        bg-[#2A8E9E] text-white px-3 py-1 rounded-md hover:bg-[#257C8A]
                    @endif transition">
                Masuk
            </a>
        </nav>

        {{-- 🔹 Tombol menu (mobile) --}}
        <button 
            @click="open = !open" 
            class="md:hidden text-gray-700 focus:outline-none"
            aria-label="Toggle menu"
        >
            {{-- Icon burger --}}
            <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            {{-- Icon close --}}
            <svg x-show="open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- 🔹 Menu Mobile --}}
    <div 
        x-show="open" 
        x-transition.origin.top.duration.200ms
        class="md:hidden bg-white border-t border-gray-200"
    >
        <div class="px-6 py-3 flex flex-col space-y-2 text-sm font-medium">
            <a href="{{ route('guest.home') }}"
               class="{{ Route::is('guest.home') ? 'text-[#2A8E9E] font-semibold' : 'text-gray-700 hover:text-[#2A8E9E]' }}">
               Beranda
            </a>
            <a href="{{ route('guest.about') }}"
               class="{{ Route::is('guest.about') ? 'text-[#2A8E9E] font-semibold' : 'text-gray-700 hover:text-[#2A8E9E]' }}">
               Tentang
            </a>
            <a href="{{ url('/admin/login') }}" 
               class="mt-2 px-4 py-2 text-center rounded-md bg-[#2A8E9E] text-white hover:bg-[#257C8A] transition">
               Masuk
            </a>
        </div>
    </div>
</header>
