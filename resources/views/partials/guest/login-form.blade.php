{{-- filepath: resources/views/partials/guest/login-form.blade.php --}}
<section class="bg-[#E9F3F4] py-20">
    <div class="max-w-5xl mx-auto bg-white rounded-lg shadow-sm p-10 md:p-14 flex flex-col md:flex-row items-center justify-between gap-10">

        {{-- Logo / gambar --}}
        <div class="w-full md:w-1/2 flex justify-center">
            <img src="{{ asset('images/logo.svg') }}" 
                 alt="LearnCheck Logo"
                 class="w-72 md:w-96 drop-shadow-lg">
        </div>

        {{-- Form area --}}
        <div class="w-full md:w-1/2">
            <h2 class="text-xl font-bold text-center text-[#00333E] mb-2">
                Selamat Datang Kembali<br>di LearnCheck!
            </h2>
            <p class="text-sm text-gray-600 text-center mb-6">
                Masuk menggunakan NIM dan password Anda, atau daftar jika belum punya akun.
            </p>

            {{-- Flash messages --}}
            @if (session('error'))
                <div class="mb-5 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" role="alert">
                    <strong class="font-semibold">Gagal!</strong>
                    <span class="block">{{ session('error') }}</span>
                </div>
            @elseif (session('success'))
                <div class="mb-5 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded" role="alert">
                    <strong class="font-semibold">Berhasil!</strong>
                    <span class="block">{{ session('success') }}</span>
                </div>
            @elseif (session('info'))
                <div class="mb-5 bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded" role="alert">
                    <span class="block">{{ session('info') }}</span>
                </div>
            @endif

            {{-- LOGIN FORM --}}
            <form action="{{ route('login', [], false) }}" method="POST" class="space-y-4">
                @csrf

                {{-- NIM --}}
                <div>
                    <label for="nim" class="block text-sm font-semibold text-gray-700 mb-1">NIM</label>
                    <input type="text" name="nim" id="nim"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]"
                           placeholder="Masukkan NIM Anda" required
                           value="{{ old('nim') }}">
                    @error('nim')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password + toggle eye --}}
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Password</label>

                    <div class="relative">
                        <input type="password" name="password" id="password"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 pr-12 focus:outline-none focus:ring-2 focus:ring-[#2A8E9E]"
                               placeholder="Masukkan password Anda" required>

                        {{-- Tombol mata --}}
                        <button type="button" id="togglePassword"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700">
                            <svg id="iconEye" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>

                    @error('password')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-between gap-3">
                    <button type="submit"
                            class="flex-1 bg-[#2A8E9E] text-white font-semibold py-2 rounded-md hover:bg-[#257C8A] transition">
                        Masuk
                    </button>

                    <a href="{{ route('register') }}" 
                       class="inline-block px-4 py-2 border border-[#2A8E9E] text-[#2A8E9E] rounded-md hover:bg-[#f0fdfa]">
                       Daftar
                    </a>
                </div>

                <div class="text-center">
                    <a href="{{ route('password.request') }}" class="text-sm text-gray-600 hover:underline">
                        Lupa password?
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>

{{-- JS Toggle Password --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('togglePassword');
    const pwField = document.getElementById('password');
    const nimField = document.getElementById('nim');
    const icon = document.getElementById('iconEye');
    const loadedAt = Date.now();

    document.addEventListener('visibilitychange', () => {
        if (
            document.visibilityState === 'visible' &&
            Date.now() - loadedAt > 90 * 60 * 1000 &&
            (!pwField || pwField.value === '') &&
            (!nimField || nimField.value === '')
        ) {
            window.location.reload();
        }
    });

    toggle.addEventListener('click', () => {
        if (pwField.type === 'password') {
            pwField.type = 'text';
            // optional change icon to "eye-off"
            icon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18"/>
                <path stroke-linecap="round" stroke-linejoin="round" 
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 
                    0 8.268 2.943 9.542 7-1.274 4.057-5.065 
                    7-9.542 7-1.345 0-2.622-.26-3.79-.725"/>
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            `;
        } else {
            pwField.type = 'password';
            // restore eye icon
            icon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 
                    0 8.268 2.943 9.542 7-1.274 4.057-5.065 
                    7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            `;
        }
    });
});
</script>
