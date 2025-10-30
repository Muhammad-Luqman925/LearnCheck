<footer class="bg-white text-gray-700 border-t border-gray-200 mt-6 pb-6">
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-center px-6 py-6 space-y-4 md:space-y-0 ">
        
        {{-- 🔹 Kiri: Logo & Deskripsi --}}
        <div class="flex items-center space-x-3">
            <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="w-7 h-7">
            <div>
                <h2 class="font-semibold text-[#00333E] text-lg">LearnCheck</h2>
                <p class="text-sm text-gray-600">Kuis Fisika Adaptif Berbasis IT untuk membantu mahasiswa memahami konsep dengan interaktif.</p>
            </div>
        </div>

        {{-- 🔹 Tengah: Navigasi --}}
        <nav class="flex flex-wrap justify-center gap-6 text-sm font-medium">
            <a href="{{ route('mahasiswa.dashboard') }}" class="hover:text-[#2A8E9E] transition">Halaman Utama</a>
            <a href="{{ route('mahasiswa.kuis') }}" class="hover:text-[#2A8E9E] transition">Kuis</a>
            <a href="{{ route('mahasiswa.panduan') }}" class="hover:text-[#2A8E9E] transition">Panduan</a>
            <a href="{{ route('mahasiswa.hasil-kuis') }}" class="hover:text-[#2A8E9E] transition">Hasil</a>
        </nav>
    </div>

    {{-- 🔹 Garis Pembatas --}}
    <hr class="border-gray-300">

    {{-- 🔹 Bawah: Copyright --}}
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-center px-6 py-3 text-sm text-gray-500">
        <p>© 2025 Muhammad Luqman — Universitas Mulawarman</p>
        <p>© LearnCheck. All rights reserved.</p>
    </div>
</footer>
