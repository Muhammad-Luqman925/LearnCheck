<footer class="bg-white text-gray-700">
    <div class="max-w-6xl mx-auto px-6 pt-10 pb-6">
        {{-- Logo & teks deskripsi --}}
        <div class="flex flex-col md:flex-row justify-between items-start gap-8">
            <div>
                <div class="flex items-center space-x-2 mb-3">
                    <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="w-6 h-6">
                    <span class="font-semibold text-lg text-[#00333E]">LearnCheck</span>
                </div>
                <p class="text-sm text-gray-600">Kuis Adaptif Fisika Berbasis IT</p>
            </div>

            <div class="flex space-x-6 text-sm text-gray-700">
                <a href="{{ route('guest.home') }}" class="hover:text-[#2A8E9E]">Beranda</a>
                <a href="{{ route('guest.about') }}" class="hover:text-[#2A8E9E]">Tentang</a>
                <a href="{{ route('guest.login') }}" class="hover:text-[#2A8E9E]">Masuk kuis </a>
            </div>
        </div>
    </div>

    {{-- Tambahkan jarak sebelum garis --}}
    <hr class="border-gray-300 my-4 md:my-6">

    {{-- Bagian bawah --}}
    <div class="max-w-6xl mx-auto px-6 pb-6 flex justify-between text-sm text-gray-500">
        <p>©2025 Muhammad Luqman</p>
        <p>© 2025 LearnCheck. All rights reserved.</p>
    </div>
</footer>
