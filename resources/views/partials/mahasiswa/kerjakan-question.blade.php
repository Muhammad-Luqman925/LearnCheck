@php
    $letters = ['A', 'B', 'C', 'D', 'E', 'F'];
    $confidenceLevels = [
        ['value' => 'Sangat yakin', 'short' => 'Sangat Yakin', 'hint' => '100% mantap'],
        ['value' => 'Yakin', 'short' => 'Yakin', 'hint' => 'Cukup pasti'],
        ['value' => 'Tidak yakin', 'short' => 'Tidak Yakin', 'hint' => 'Masih ragu'],
        ['value' => 'Sama sekali tidak yakin', 'short' => 'Sama Sekali Tidak Yakin', 'hint' => 'Menebak'],
    ];
    $optionsList = array_values($question->options);
    $reasonsList = array_values($question->reason_options);
@endphp

<form
    id="quizForm"
    x-ref="quizForm"
    x-data="{
        tier1: '',
        tier2: '',
        tier3: '',
        tier4: '',
        showConfirm: false,
        isSubmitting: false,
        get isComplete() {
            return this.tier1 !== '' && this.tier2 !== '' && this.tier3 !== '' && this.tier4 !== '';
        }
    }"
    @submit.prevent="if (isComplete) { showConfirm = true; }"
    action="{{ route('mahasiswa.kuis.jawab', $session->id) }}"
    method="POST"
    class="space-y-5 pb-8"
>
    @csrf
    <input type="hidden" name="question_id" value="{{ $question->id }}">

    {{-- =========================================================
         TIER 1: PERTANYAAN UTAMA (KONSEP FISIKA)
    ========================================================== --}}
    <section class="glass-panel p-6 sm:p-8 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-flame-500/15 text-flame-500 border border-flame-500/25">
                <span>Tier 1 · Konsep Utama</span>
            </span>
            <span class="text-xs font-medium lc-text-muted">Pilih satu jawaban konsep yang paling tepat</span>
        </div>

        <p class="text-base sm:text-lg font-semibold lc-text-primary leading-relaxed">
            {{ $question->question_text }}
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
            @foreach ($optionsList as $idx => $option)
                @php $letter = $letters[$idx] ?? chr(65 + $idx); @endphp
                <label
                    :class="tier1 === @js($option) ? 'is-selected' : ''"
                    class="glass-option p-4 flex items-start gap-3.5 cursor-pointer select-none"
                >
                    <input
                        type="radio"
                        name="selected_answer"
                        value="{{ $option }}"
                        x-model="tier1"
                        class="sr-only"
                        required
                    >
                    <span
                        :class="tier1 === @js($option)
                            ? 'bg-flame-500 text-white border-flame-500 shadow-sm shadow-flame-500/40'
                            : 'bg-[var(--surface-elevated)] lc-text-secondary lc-border'"
                        class="w-8 h-8 rounded-xl border font-extrabold text-xs flex items-center justify-center shrink-0 transition"
                    >
                        {{ $letter }}
                    </span>
                    <span class="text-sm font-medium lc-text-primary leading-relaxed pt-1 flex-1">
                        {{ $option }}
                    </span>
                </label>
            @endforeach
        </div>
    </section>

    {{-- =========================================================
         TIER 2: TINGKAT KEYAKINAN JAWABAN KONSEP
    ========================================================== --}}
    <section class="glass-panel p-5 sm:p-6 space-y-3.5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-amber-500/15 text-amber-500 border border-amber-500/25">
                Tier 2 · Keyakinan Jawaban Konsep
            </span>
            <span class="text-xs lc-text-muted">Seberapa yakin Anda dengan pilihan pada Tier 1?</span>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5">
            @foreach ($confidenceLevels as $conf)
                <label
                    :class="tier2 === @js($conf['value']) ? 'is-selected' : 'lc-text-primary'"
                    class="glass-pill px-3.5 py-3 text-center cursor-pointer select-none flex flex-col items-center justify-center gap-0.5"
                >
                    <input
                        type="radio"
                        name="confidence_concept"
                        value="{{ $conf['value'] }}"
                        x-model="tier2"
                        class="sr-only"
                        required
                    >
                    <span class="text-xs sm:text-sm font-bold leading-snug">{{ $conf['short'] }}</span>
                    <span :class="tier2 === @js($conf['value']) ? 'text-white/80' : 'lc-text-muted'" class="text-[11px]">
                        {{ $conf['hint'] }}
                    </span>
                </label>
            @endforeach
        </div>
    </section>

    {{-- =========================================================
         TIER 3: PENALARAN / ALASAN ILMIAH
    ========================================================== --}}
    <section class="glass-panel p-6 sm:p-8 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-flame-500/15 text-flame-500 border border-flame-500/25">
                <span>Tier 3 · Penalaran Ilmiah</span>
            </span>
            <span class="text-xs font-medium lc-text-muted">Pilih alasan fisika yang mendasari jawaban Anda</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
            @foreach ($reasonsList as $idx => $reason)
                @php $letter = $letters[$idx] ?? chr(65 + $idx); @endphp
                <label
                    :class="tier3 === @js($reason) ? 'is-selected' : ''"
                    class="glass-option p-4 flex items-start gap-3.5 cursor-pointer select-none"
                >
                    <input
                        type="radio"
                        name="selected_reason"
                        value="{{ $reason }}"
                        x-model="tier3"
                        class="sr-only"
                        required
                    >
                    <span
                        :class="tier3 === @js($reason)
                            ? 'bg-flame-500 text-white border-flame-500 shadow-sm shadow-flame-500/40'
                            : 'bg-[var(--surface-elevated)] lc-text-secondary lc-border'"
                        class="w-8 h-8 rounded-xl border font-extrabold text-xs flex items-center justify-center shrink-0 transition"
                    >
                        {{ $letter }}
                    </span>
                    <span class="text-sm font-medium lc-text-primary leading-relaxed pt-1 flex-1">
                        {{ $reason }}
                    </span>
                </label>
            @endforeach
        </div>
    </section>

    {{-- =========================================================
         TIER 4: TINGKAT KEYAKINAN PENALARAN
    ========================================================== --}}
    <section class="glass-panel p-5 sm:p-6 space-y-3.5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-emerald-500/15 text-emerald-500 border border-emerald-500/25">
                Tier 4 · Keyakinan Penalaran
            </span>
            <span class="text-xs lc-text-muted">Seberapa yakin Anda dengan alasan pada Tier 3?</span>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5">
            @foreach ($confidenceLevels as $conf)
                <label
                    :class="tier4 === @js($conf['value']) ? 'is-selected' : 'lc-text-primary'"
                    class="glass-pill px-3.5 py-3 text-center cursor-pointer select-none flex flex-col items-center justify-center gap-0.5"
                >
                    <input
                        type="radio"
                        name="confidence_reason"
                        value="{{ $conf['value'] }}"
                        x-model="tier4"
                        class="sr-only"
                        required
                    >
                    <span class="text-xs sm:text-sm font-bold leading-snug">{{ $conf['short'] }}</span>
                    <span :class="tier4 === @js($conf['value']) ? 'text-white/80' : 'lc-text-muted'" class="text-[11px]">
                        {{ $conf['hint'] }}
                    </span>
                </label>
            @endforeach
        </div>
    </section>

    {{-- =========================================================
         ACTION FOOTER BAR (4-Tier Completeness + Submit Trigger)
    ========================================================== --}}
    <div class="glass-hud rounded-2xl p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="font-semibold lc-text-secondary mr-1">Kelengkapan:</span>
            <span :class="tier1 ? 'bg-emerald-500/15 text-emerald-500 border-emerald-500/30' : 'bg-[var(--surface-elevated)] lc-text-muted lc-border'"
                  class="px-2.5 py-1 rounded-lg border font-semibold transition">
                T1 <span x-text="tier1 ? '✓' : '•'"></span>
            </span>
            <span :class="tier2 ? 'bg-emerald-500/15 text-emerald-500 border-emerald-500/30' : 'bg-[var(--surface-elevated)] lc-text-muted lc-border'"
                  class="px-2.5 py-1 rounded-lg border font-semibold transition">
                T2 <span x-text="tier2 ? '✓' : '•'"></span>
            </span>
            <span :class="tier3 ? 'bg-emerald-500/15 text-emerald-500 border-emerald-500/30' : 'bg-[var(--surface-elevated)] lc-text-muted lc-border'"
                  class="px-2.5 py-1 rounded-lg border font-semibold transition">
                T3 <span x-text="tier3 ? '✓' : '•'"></span>
            </span>
            <span :class="tier4 ? 'bg-emerald-500/15 text-emerald-500 border-emerald-500/30' : 'bg-[var(--surface-elevated)] lc-text-muted lc-border'"
                  class="px-2.5 py-1 rounded-lg border font-semibold transition">
                T4 <span x-text="tier4 ? '✓' : '•'"></span>
            </span>
        </div>

        <button
            type="submit"
            data-quiz-safe
            :disabled="isSubmitting"
            :class="!isComplete ? 'opacity-90' : ''"
            class="quiz-safe lc-btn-primary !px-6 !py-3 disabled:opacity-50"
        >
            <span>Kunci Jawaban & Berikutnya</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
        </button>
    </div>

    {{-- =========================================================
         FROSTED GLASS CONFIRMATION MODAL
    ========================================================== --}}
    <div
        x-show="showConfirm"
        x-cloak
        x-transition.opacity.duration.180ms
        class="fixed inset-0 z-50 bg-black/65 backdrop-blur-md flex items-center justify-center p-4"
    >
        <div class="glass-panel max-w-md w-full p-6 sm:p-8 text-center space-y-5">
            <div class="w-12 h-12 rounded-2xl bg-flame-500/15 border border-flame-500/30 text-flame-500 flex items-center justify-center mx-auto font-extrabold text-lg">
                ?
            </div>

            <div class="space-y-1.5">
                <h2 class="text-xl font-extrabold lc-text-primary">Kunci Jawaban Soal Ini?</h2>
                <p class="text-xs sm:text-sm lc-text-secondary leading-relaxed">
                    Pastikan pilihan Tier 1 hingga Tier 4 sudah sesuai. Setelah berpindah ke soal adaptif berikutnya, Anda <strong>tidak dapat kembali</strong> ke soal ini.
                </p>
            </div>

            <div class="flex items-center justify-center gap-3 pt-1">
                <button
                    type="button"
                    data-quiz-safe
                    :disabled="isSubmitting"
                    @click="showConfirm = false"
                    class="quiz-safe lc-btn-secondary flex-1 disabled:opacity-50"
                >
                    Periksa Lagi
                </button>

                <button
                    type="button"
                    data-quiz-safe
                    :disabled="isSubmitting"
                    @click="
                        isSubmitting = true;
                        if (window.quizDisableNavigationProtection) window.quizDisableNavigationProtection();
                        $refs.quizForm.submit();
                    "
                    class="quiz-safe lc-btn-primary flex-1 disabled:opacity-60"
                >
                    <span x-show="!isSubmitting">Ya, Saya Yakin</span>
                    <span x-show="isSubmitting" x-cloak class="inline-flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        <span>Memproses...</span>
                    </span>
                </button>
            </div>
        </div>
    </div>
</form>

<script>
window.quizDisableNavigationProtection = function () {
    try { window.onbeforeunload = null; } catch (e) {}
    try { window._quizNavigationProtected = false; } catch (e) {}
};
</script>
