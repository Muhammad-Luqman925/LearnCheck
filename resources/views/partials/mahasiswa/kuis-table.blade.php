<section
    x-data="{
        openModal: false,
        selectedQuiz: null,
        selectedTitle: '',
        selectedDuration: 600,
        isLoading: false,
        accessCode: '',
        errorMessage: ''
    }"
    class="space-y-4"
>
    {{-- Bento Cards Grid for Quizzes --}}
    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse ($daftarKuis as $kuis)
            @php
                $isFinished = $kuis['status'] === 'Sudah Dikerjakan';
                $isStopped = $kuis['session'] && $kuis['session']->stopped_by === 'browser_close' && !$kuis['session']->finished_at;
                $isInProgress = $kuis['session'] && !$kuis['session']->finished_at && !$isStopped;
                $minutes = isset($kuis['durasi']) ? round($kuis['durasi'] / 60) : 0;
                $standing = $kuis['standing'] ?? null;
            @endphp

            <div class="bento-card p-6 flex flex-col justify-between space-y-5 hover:border-flame-500/40">
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        @if ($isFinished)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-500 border border-emerald-500/25">
                                <span>●</span><span>Sudah Dikerjakan</span>
                            </span>
                        @elseif ($isStopped || $isInProgress)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-500/15 text-amber-500 border border-amber-500/25">
                                <span>●</span><span>{{ $kuis['status'] }}</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-flame-500/15 text-flame-500 border border-flame-500/25">
                                <span>●</span><span>Siap Dikerjakan</span>
                            </span>
                        @endif

                        <span class="text-xs font-semibold lc-text-muted">{{ $minutes }} menit</span>
                    </div>

                    <h2 class="text-lg font-extrabold lc-text-primary leading-snug">{{ $kuis['judul'] }}</h2>

                    @if (!empty($kuis['deskripsi']))
                        <p class="text-xs lc-text-secondary line-clamp-2 leading-relaxed">{{ $kuis['deskripsi'] }}</p>
                    @else
                        <p class="text-xs lc-text-secondary leading-relaxed">
                            Evaluasi diagnostik fisika adaptif 4-tier ({{ $kuis['jumlah_topik'] ?? 0 }} topik materi).
                        </p>
                    @endif
                </div>

                <div class="space-y-3 pt-3 border-t lc-border">
                    <div class="flex items-center justify-between text-xs lc-text-secondary">
                        <span>Tanggal: <strong class="lc-text-primary">{{ $kuis['tanggal'] ?? '-' }}</strong></span>
                        @if ($standing)
                            <a href="{{ route('mahasiswa.standings', ['quiz_id' => $kuis['id']]) }}"
                               class="font-bold text-flame-500 hover:underline">
                                Rank #{{ $standing['rank'] }} ({{ $standing['mastery_percent'] }}%)
                            </a>
                        @else
                            <a href="{{ route('mahasiswa.standings', ['quiz_id' => $kuis['id']]) }}"
                               class="lc-text-muted hover:text-flame-500 transition">
                                Klasemen Kuis →
                            </a>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        @if ($isFinished && $kuis['session'])
                            <a href="{{ route('mahasiswa.hasil-kuis.detail', $kuis['session']->id) }}"
                               class="lc-btn-secondary flex-1 !py-2 !text-xs">
                                Detail Analisis
                            </a>
                            <a href="{{ route('mahasiswa.kuis.selesai', $kuis['session']->id) }}"
                               class="lc-btn-primary !py-2 !px-3.5 !text-xs">
                                Trofi & Rank
                            </a>
                        @elseif ($isStopped && $kuis['session'])
                            <a href="{{ route('mahasiswa.kuis.resume', $kuis['session']->id) }}"
                               class="lc-btn-primary w-full !py-2.5 !text-xs">
                                Lanjutkan Kuis Terhenti →
                            </a>
                        @elseif ($isInProgress && $kuis['session'])
                            <a href="{{ route('mahasiswa.kuis.soal', $kuis['session']->id) }}"
                               class="lc-btn-primary w-full !py-2.5 !text-xs">
                                Kembali ke Ruang Soal →
                            </a>
                        @else
                            <button
                                type="button"
                                @click="
                                    openModal = true;
                                    selectedQuiz = {{ $kuis['id'] }};
                                    selectedTitle = @js($kuis['judul']);
                                    selectedDuration = {{ $kuis['durasi'] ?? 600 }};
                                    accessCode = '';
                                    errorMessage = '';
                                "
                                class="lc-btn-primary w-full !py-2.5 !text-xs"
                            >
                                <span>Mulai Kuis</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/>
                                </svg>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 xl:col-span-3 bento-card p-12 text-center space-y-2">
                <p class="text-lg font-bold lc-text-primary">Belum Ada Kuis Aktif</p>
                <p class="text-sm lc-text-secondary">Silakan hubungi dosen atau pengajar Anda untuk mengaktifkan sesi kuis.</p>
            </div>
        @endforelse
    </div>

    {{-- Frosted Glass Access Code Modal --}}
    <div
        x-show="openModal"
        x-cloak
        x-transition.opacity.duration.200ms
        class="fixed inset-0 z-50 bg-black/65 backdrop-blur-md flex items-center justify-center p-4"
    >
        <div
            @click.outside="if (!isLoading) openModal = false"
            class="glass-panel max-w-lg w-full p-6 sm:p-8 relative space-y-5"
        >
            <button
                type="button"
                @click="openModal = false"
                class="absolute top-4 right-4 w-8 h-8 rounded-xl border lc-border bg-[var(--surface-elevated)] lc-text-secondary hover:lc-text-primary flex items-center justify-center cursor-pointer"
            >
                ✕
            </button>

            <div class="space-y-1.5 pr-8">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-bold uppercase tracking-wider bg-flame-500/15 text-flame-500">
                    Verifikasi Ruang Ujian
                </span>
                <h2 class="text-xl font-extrabold lc-text-primary" x-text="selectedTitle || 'Kuis Adaptif 4-Tier'"></h2>
                <p class="text-xs lc-text-secondary">
                    Durasi pengerjaan: <strong class="lc-text-primary" x-text="Math.round(selectedDuration / 60) + ' menit'"></strong> · Mode Fullscreen Glass otomatis aktif.
                </p>
            </div>

            <div class="bento-elevated p-4 text-xs lc-text-secondary space-y-2">
                <p class="font-bold lc-text-primary">Ketentuan Evaluasi Adaptif 4-Tier:</p>
                <ul class="list-disc ml-4 space-y-1">
                    <li>Tingkat kesulitan & jumlah soal menyesuaikan jawaban Anda secara adaptif.</li>
                    <li>Setiap soal terdiri dari <strong>4 Tier</strong> (Konsep, Keyakinan Konsep, Alasan, Keyakinan Alasan).</li>
                    <li>Jangan berpindah tab browser lebih dari 3 kali selama kuis berlangsung.</li>
                </ul>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">
                    Kode Akses Kuis
                </label>
                <input
                    type="text"
                    x-model="accessCode"
                    @keydown.enter.prevent="$refs.verifyBtn.click()"
                    placeholder="Masukkan kode akses dari dosen/guru"
                    class="lc-input font-semibold tracking-wider"
                >
                <template x-if="errorMessage">
                    <p class="text-xs text-red-500 font-medium mt-1.5" x-text="errorMessage"></p>
                </template>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" @click="openModal = false" class="lc-btn-secondary">
                    Batal
                </button>

                <button
                    type="button"
                    x-ref="verifyBtn"
                    @click="
                        isLoading = true;
                        errorMessage = '';

                        fetch(`/mahasiswa/kuis/${selectedQuiz}/verifikasi-kode`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ access_code: accessCode })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (!data.success) {
                                errorMessage = data.message || 'Kode kuis tidak valid.';
                                isLoading = false;
                            } else {
                                window.location.href = data.redirect;
                            }
                        })
                        .catch(() => {
                            errorMessage = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
                            isLoading = false;
                        });
                    "
                    :disabled="isLoading"
                    class="lc-btn-primary disabled:opacity-60"
                >
                    <template x-if="!isLoading">
                        <span>Masuk Ruang Ujian →</span>
                    </template>
                    <template x-if="isLoading">
                        <span class="inline-flex items-center gap-2">
                            <svg class="animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span>Memverifikasi...</span>
                        </span>
                    </template>
                </button>
            </div>
        </div>
    </div>
</section>
