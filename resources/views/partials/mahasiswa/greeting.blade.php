<div class="bg-[#2A8E9E] text-white rounded-xl p-6 flex justify-between items-center">
    <div>
        <h2 class="text-lg font-semibold">Halo, {{  $user->name ?? 'Mahasiswa' }} 👋</h2>
                {{-- 🔹 Tambahkan informasi jurusan & kelas --}}
        <p class="text-sm mt-1">
            {{ $user->major->name ?? 'Jurusan tidak tersedia' }} 
            @if ($user->class)
                — {{ $user->class->name }}
            @endif
        </p>
        <p class="text-sm mt-2 max-w-md">
            Ingat, setiap usaha kecil akan meningkatkan pemahamanmu. 
            Jangan takut untuk membuat kesalahan, karena kita belajar dari kesalahan kita!
        </p>
        <a href="{{ route('mahasiswa.kuis') }}" 
           class="inline-block mt-4 bg-white text-[#2A8E9E] px-4 py-2 rounded-md text-sm font-medium hover:bg-[#E0F7FA]">
           Mulai Kuis Baru
        </a>
        <a href="{{ route('mahasiswa.panduan') }}" 
           class="inline-block mt-4 bg-white text-[#2A8E9E] px-4 py-2 rounded-md text-sm font-medium hover:bg-[#E0F7FA]">
           Panduan Penggunaan
        </a>
    </div>
    <x-avatar :user="$user" size="80" />
</div>
