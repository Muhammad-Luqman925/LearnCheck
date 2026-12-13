<section class="py-12 sm:py-20 px-4 sm:px-6">
    <div class="max-w-md mx-auto bento-card p-8 sm:p-10 space-y-6">
        <div class="text-center space-y-2">
            <div class="w-12 h-12 rounded-2xl bg-flame-500/15 border border-flame-500/25 flex items-center justify-center mx-auto text-flame-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold lc-text-primary">Lupa Password</h1>
            <p class="text-sm lc-text-secondary">
                Masukkan NIM/NISN Anda dan kami akan mengirimkan tautan pemulihan ke email terdaftar.
            </p>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-500">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-500">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.email', [], false) }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5" for="nim">
                    NIM / NISN
                </label>
                <input type="text" name="nim" id="nim"
                       value="{{ old('nim') }}"
                       class="lc-input"
                       placeholder="Masukkan NIM atau NISN Anda" required>
            </div>

            <button type="submit" class="lc-btn-primary w-full !py-2.5">
                <span>Kirim Link Reset Password</span>
            </button>

            <div class="text-center pt-1">
                <a href="{{ route('login') }}" class="text-xs font-semibold text-flame-500 hover:underline">
                    ← Kembali ke Halaman Login
                </a>
            </div>
        </form>
    </div>
</section>
