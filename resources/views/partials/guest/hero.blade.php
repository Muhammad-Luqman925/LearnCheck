<section class="bg-[#E9F3F4] py-20">
    <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-10">
        
        {{-- Kiri: teks hero --}}
        <div class="md:w-1/2 space-y-6">
            <h1 class="text-4xl font-extrabold text-[#00333E] leading-tight">
                Kuis Fisika Adaptif <br> Berbasis IT
            </h1>

            <p class="text-gray-700 max-w-md">
                LearnCheck membantu Anda memahami konsep fisika dengan cara yang interaktif dan disesuaikan.
            </p>

            <div class="flex flex-wrap gap-4">
                <a href="{{ route('guest.login') }}" 
                   class="px-6 py-2 rounded-md bg-[#2A8E9E] text-white font-medium hover:bg-[#257C8A] transition">
                    Mulai Kuis
                </a>

                <a href="{{ route('guest.about') }}" 
                   class="px-6 py-2 rounded-md bg-[#00333E] text-white font-medium hover:bg-[#01262E] transition">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>

        {{-- Kanan: ilustrasi hero --}}
        <div class="md:w-1/2 flex justify-center">
            <img src="{{ asset('images/hero-learncheck.png') }}" 
                 alt="Ilustrasi Kuis Fisika Adaptif" 
                 class="max-w-md w-full rounded-md drop-shadow-lg">
        </div>
    </div>
</section>
