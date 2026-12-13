<section class="py-10 sm:py-16 px-4 sm:px-6">
    <div class="max-w-4xl mx-auto bento-card overflow-hidden grid md:grid-cols-12">
        {{-- Left Visual Showcase --}}
        <div class="md:col-span-5 bento-contrast !rounded-none p-8 flex flex-col justify-between">
            <div class="space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-xs font-semibold text-flame-300 border border-white/10">
                    <span>Portal Peserta</span>
                </div>
                <h2 class="text-2xl font-extrabold text-white leading-snug">
                    Masuk ke Ruang Evaluasi Adaptif 4-Tier
                </h2>
                <p class="text-xs text-stone-300 leading-relaxed">
                    Pantau analisis miskonsepsi konsep fisika dan posisi Overall Standing Anda di setiap kuis.
                </p>
            </div>

            <div class="py-6 flex justify-center">
                <div class="w-28 h-28 rounded-3xl bg-white/5 border border-white/10 flex items-center justify-center p-5 shadow-inner">
                    <img src="{{ asset('images/logo.svg') }}" alt="LearnCheck Logo" class="w-full h-full object-contain drop-shadow">
                </div>
            </div>

            <div class="text-xs text-stone-400 border-t border-white/10 pt-4">
                Masuk sebagai pengajar?
                <a href="{{ route('dosen.login') }}" class="text-flame-400 font-semibold hover:underline ml-1">Buka Panel Dosen →</a>
            </div>
        </div>

        {{-- Right Login Form --}}
        <div class="md:col-span-7 p-8 sm:p-10">
            <div class="mb-6">
                <h1 class="text-2xl font-extrabold lc-text-primary">Selamat Datang Kembali</h1>
                <p class="text-sm lc-text-secondary mt-1">
                    Masuk menggunakan NIM/NISN dan password Anda.
                </p>
            </div>

            {{-- Flash Messages --}}
            @if (session('error'))
                <div class="mb-5 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-500" role="alert">
                    <strong class="font-semibold">Gagal:</strong> {{ session('error') }}
                </div>
            @elseif (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-500" role="alert">
                    <strong class="font-semibold">Berhasil:</strong> {{ session('success') }}
                </div>
            @elseif (session('info'))
                <div class="mb-5 rounded-xl border border-flame-500/30 bg-flame-500/10 px-4 py-3 text-sm text-flame-500" role="alert">
                    {{ session('info') }}
                </div>
            @endif

            <form action="{{ route('login', [], false) }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="nim" class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">NIM / NISN</label>
                    <input type="text" name="nim" id="nim"
                           class="lc-input"
                           placeholder="Masukkan NIM atau NISN Anda" required
                           value="{{ old('nim') }}">
                    @error('nim')
                        <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary">Password</label>
                        <a href="{{ route('password.request') }}" class="text-xs font-medium text-flame-500 hover:underline">
                            Lupa password?
                        </a>
                    </div>

                    <div class="relative">
                        <input type="password" name="password" id="password"
                               class="lc-input !pr-11"
                               placeholder="Masukkan password Anda" required>
                        <button type="button" id="togglePassword"
                                class="absolute right-3 top-1/2 -translate-y-1/2 lc-text-muted hover:lc-text-primary cursor-pointer"
                                aria-label="Tampilkan password">
                            <svg id="iconEye" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <button type="submit" class="lc-btn-primary flex-1 !py-2.5">
                        <span>Masuk Sekarang</span>
                    </button>
                    <a href="{{ route('register') }}" class="lc-btn-secondary !py-2.5 justify-center">
                        <span>Daftar Akun Baru</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>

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

    toggle?.addEventListener('click', () => {
        if (pwField.type === 'password') {
            pwField.type = 'text';
            icon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-1.345 0-2.622-.26-3.79-.725"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            `;
        } else {
            pwField.type = 'password';
            icon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            `;
        }
    });
});
</script>
