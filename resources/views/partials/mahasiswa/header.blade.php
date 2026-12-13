<header x-data="{ open: false }" class="bg-white shadow-sm border-b border-gray-200 fixed top-0 left-0 w-full z-50">
    <div class="max-w-6xl mx-auto flex justify-between items-center px-6 py-4">
        
        {{-- 🔹 Logo & Nama --}}
        <a href="{{ route('mahasiswa.dashboard') }}" class="flex items-center space-x-2">
            <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="w-7 h-7">
            <span class="font-semibold text-gray-800 text-lg tracking-wide">LearnCheck</span>
        </a>

        {{-- 🔹 Navigasi (Desktop) --}}
        <nav class="hidden md:flex items-center space-x-6 text-sm font-medium">
            <a href="{{ route('mahasiswa.dashboard') }}"
               class="{{ Route::is('mahasiswa.dashboard') ? 'bg-[#2A8E9E] text-white px-3 py-1 rounded-md' : 'text-gray-700 hover:text-[#2A8E9E]' }}">
                Halaman Utama
            </a>

                <a href="{{ route('mahasiswa.kuis') }}" 
                class="font-medium {{ request()->routeIs('mahasiswa.kuis') || request()->routeIs('mahasiswa.kuis.*') ? 'bg-[#2A8E9E] text-white px-3 py-1 rounded-md' : 'text-gray-700 hover:text-[#2A8E9E]' }}">
                Kuis
                </a>

            <a href="{{ route('mahasiswa.panduan') }}"
               class="{{ Route::is('mahasiswa.panduan') ? 'bg-[#2A8E9E] text-white px-3 py-1 rounded-md' : 'text-gray-700 hover:text-[#2A8E9E]' }}">
                Panduan Penggunaan
            </a>

            <a href="{{ route('mahasiswa.hasil-kuis') }}"
               class="font-medium {{ request()->routeIs('mahasiswa.hasil-kuis') || request()->routeIs('mahasiswa.hasil-kuis.*') ? 'bg-[#2A8E9E] text-white px-3 py-1 rounded-md' : 'text-gray-700 hover:text-[#2A8E9E]' }}">
                Hasil
            </a>



            {{-- Tombol keluar --}}
            <form method="POST" action="{{ route('guest.logout', [], false) }}">
                @csrf
                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded-md hover:bg-red-700">
                    Keluar
                </button>
            </form>
        </nav>

        {{-- 🔹 Tombol menu (mobile) --}}
        <button @click="open = !open" class="md:hidden text-gray-700 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" 
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    {{-- 🔹 Menu mobile --}}
    <div x-show="open" x-transition.origin.top.duration.200ms 
         class="md:hidden bg-white border-t border-gray-200">
        <div class="px-6 py-3 flex flex-col space-y-2 text-sm font-medium">
            <a href="{{ route('mahasiswa.dashboard') }}"
               class="{{ Route::is('mahasiswa.dashboard') ? 'text-[#2A8E9E] font-semibold' : 'text-gray-700 hover:text-[#2A8E9E]' }}">
               Halaman Utama
            </a>

            <a href="{{ route('mahasiswa.kuis') }}"
               class="{{ Route::is('mahasiswa.kuis') ? 'text-[#2A8E9E] font-semibold' : 'text-gray-700 hover:text-[#2A8E9E]' }}">
               Kuis
            </a>

            <a href="{{ route('mahasiswa.panduan') }}"
               class="{{ Route::is('mahasiswa.panduan') ? 'text-[#2A8E9E] font-semibold' : 'text-gray-700 hover:text-[#2A8E9E]' }}">
               Panduan Penggunaan 
            </a>

            <a href="{{ route('mahasiswa.hasil-kuis') }}"
               class="{{ Route::is('mahasiswa.hasil-kuis') ? 'text-[#2A8E9E] font-semibold' : 'text-gray-700 hover:text-[#2A8E9E]' }}">
               Hasil
            </a>

            
            <form method="POST" action="{{ route('guest.logout', [], false) }}">
                @csrf
                <button type="submit"
                        class="w-full mt-2 px-4 py-2 text-center rounded-md bg-red-600 text-white hover:bg-red-700 transition">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</header>
