<section class="py-12 sm:py-20 px-4 sm:px-6">
    <div class="max-w-md mx-auto bento-card p-8 sm:p-10 space-y-6">
        <div class="text-center space-y-2">
            <div class="w-12 h-12 rounded-2xl bg-flame-500/15 border border-flame-500/25 flex items-center justify-center mx-auto text-flame-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold lc-text-primary">Atur Password Baru</h1>
            <p class="text-sm lc-text-secondary">
                Masukkan password baru Anda. Tautan pemulihan berlaku selama 10 menit.
            </p>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-500">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-500">
                {{ session('error') }}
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

        <form action="{{ route('password.update', [], false) }}" method="POST" class="space-y-4">
            @csrf

            <input type="hidden" name="token" value="{{ old('token', request()->query('token')) }}">
            <input type="hidden" name="nim" value="{{ old('nim', request()->query('nim')) }}">

            <div>
                <label for="nim_display" class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">NIM / NISN</label>
                <input type="text" id="nim_display"
                       class="lc-input opacity-75 cursor-not-allowed"
                       value="{{ old('nim', request()->query('nim')) }}" readonly>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Password Baru</label>
                <input type="password" name="password" id="password"
                       class="lc-input"
                       placeholder="Minimal 8 karakter" required>
                @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="lc-input"
                       placeholder="Ulangi password baru" required>
            </div>

            <label class="inline-flex items-center gap-2 cursor-pointer text-xs lc-text-secondary">
                <input type="checkbox" id="show_pw" class="rounded border-stone-400 text-flame-500 focus:ring-flame-500">
                <span>Tampilkan password</span>
            </label>

            <button type="submit" class="lc-btn-primary w-full !py-2.5">
                <span>Simpan Password Baru</span>
            </button>

            <div class="text-center pt-1">
                <a href="{{ route('login') }}" class="text-xs font-semibold text-flame-500 hover:underline">
                    ← Kembali ke Halaman Login
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const show = document.getElementById('show_pw');
            const p1 = document.getElementById('password');
            const p2 = document.getElementById('password_confirmation');

            show?.addEventListener('change', function () {
                const type = this.checked ? 'text' : 'password';
                if (p1) p1.type = type;
                if (p2) p2.type = type;
            });
        });
    </script>
</section>
