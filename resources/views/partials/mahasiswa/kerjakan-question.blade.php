{{-- 🧭 Nonaktifkan popup bawaan browser --}}
<script>
window.onbeforeunload = null;
</script>

{{-- 
    PERBAIKAN: 
    Menambahkan `isSubmitting: false` untuk melacak status loading.
--}}
<form 
    x-data="{ showConfirm: false, isSubmitting: false }"
    @submit.prevent="showConfirm = true"
    x-ref="quizForm"
    action="{{ route('mahasiswa.kuis.jawab', $session->id) }}" 
    method="POST"
    class="space-y-8 bg-white shadow-md rounded-2xl p-8 border border-gray-200"
>
    @csrf

    {{-- 🔹 Hidden field untuk soal aktif --}}
    <input type="hidden" name="question_id" value="{{ $question->id }}">

    {{-- =============================== --}}
    {{-- 🔸 Tingkat 1: Pertanyaan Utama --}}
    {{-- =============================== --}}
    <div>
        <h2 class="font-semibold text-gray-800 mb-2">[Tingkat 1: Pertanyaan Utama]</h2>
        <p class="text-gray-700 mb-3 leading-relaxed">{{ $question->question_text }}</p>

        @foreach ($question->options as $option)
            <label class="flex items-center space-x-2 mb-1 cursor-pointer hover:bg-gray-50 p-1 rounded-md transition">
                <input type="radio" name="selected_answer" value="{{ $option }}" required>
                <span>{{ $option }}</span>
            </label>
        @endforeach
    </div>

    {{-- ================================== --}}
    {{-- 🔸 Tingkat 2: Keyakinan pada Jawaban --}}
    {{-- ================================== --}}
    <div>
        <h2 class="font-semibold text-gray-800 mb-2">[Tingkat 2: Keyakinan pada Jawaban]</h2>
        @foreach (['Sangat yakin', 'Yakin', 'Tidak yakin', 'Sama sekali tidak yakin'] as $conf)
            <label class="flex items-center space-x-2 mb-1 cursor-pointer hover:bg-gray-50 p-1 rounded-md transition">
                <input type="radio" name="confidence_concept" value="{{ $conf }}" required>
                <span>{{ $conf }}</span>
            </label>
        @endforeach
    </div>

    {{-- ======================== --}}
    {{-- 🔸 Tingkat 3: Penalaran --}}
    {{-- ======================== --}}
    <div>
        <h2 class="font-semibold text-gray-800 mb-2">[Tingkat 3: Penalaran]</h2>
        @foreach ($question->reason_options as $reason)
            <label class="flex items-center space-x-2 mb-1 cursor-pointer hover:bg-gray-50 p-1 rounded-md transition">
                <input type="radio" name="selected_reason" value="{{ $reason }}" required>
                <span>{{ $reason }}</span>
            </label>
        @endforeach
    </div>

    {{-- ====================================== --}}
    {{-- 🔸 Tingkat 4: Keyakinan pada Penalaran --}}
    {{-- ====================================== --}}
    <div>
        <h2 class="font-semibold text-gray-800 mb-2">[Tingkat 4: Keyakinan pada Penalaran]</h2>
        @foreach (['Sangat yakin', 'Yakin', 'Tidak yakin', 'Sama sekali tidak yakin'] as $conf)
            <label class="flex items-center space-x-2 mb-1 cursor-pointer hover:bg-gray-50 p-1 rounded-md transition">
                <input type="radio" name="confidence_reason" value="{{ $conf }}" required>
                <span>{{ $conf }}</span>
            </label>
        @endforeach
    </div>

    {{-- ============================ --}}
    {{-- 🔹 Tombol Submit Berikutnya --}}
    {{-- ============================ --}}
    <div class="w-full flex justify-end mt-8">
        {{-- Tombol ini hanya memicu modal, tidak perlu diproteksi ketat, tapi boleh didisable saat loading --}}
        <button 
            type="submit"
            :disabled="isSubmitting"
            :class="isSubmitting ? 'opacity-50 cursor-not-allowed' : 'hover:bg-[#237a88]'"
            class="quiz-safe bg-[#2A8E9E] text-white font-medium px-6 py-2 rounded-md transition-all">
            Berikutnya →
        </button>
    </div>

    {{-- ============================ --}}
    {{-- ⚠️ Modal Konfirmasi --}}
    {{-- ============================ --}}
    <div 
        x-show="showConfirm"
        x-cloak
        class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
        x-transition
    >
        <div class="bg-white rounded-xl shadow-lg p-6 w-96 text-center">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Konfirmasi Jawaban</h2>

            <p class="text-gray-600 mb-4">
                Apakah kamu yakin dengan semua jawabanmu?<br>
                Setelah lanjut ke soal berikutnya, kamu <b>tidak dapat kembali</b>.
            </p>

            <div class="flex justify-center gap-3">
                {{-- Tombol Batal: Matikan jika sedang submitting agar user tidak kabur saat request berjalan --}}
                <button 
                    type="button"
                    :disabled="isSubmitting"
                    @click="showConfirm = false"
                    class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-400 disabled:opacity-50">
                    Batal
                </button>

                {{-- 
                    🔥 TOMBOL EKSEKUSI (YANG DIPERBAIKI) 
                    1. Mengubah isSubmitting jadi true.
                    2. Submit form.
                    3. Disabled otomatis aktif saat isSubmitting true.
                --}}
                <button 
                    type="button"
                    class="quiz-safe text-white px-4 py-2 rounded-md transition-colors flex items-center justify-center min-w-[140px]"
                    :disabled="isSubmitting"
                    :class="isSubmitting ? 'bg-gray-400 cursor-not-allowed' : 'bg-[#2A8E9E] hover:bg-[#237a88]'"
                    @click=" isSubmitting = true;
                        if (window.quizDisableNavigationProtection) window.quizDisableNavigationProtection();
                        // submit native form (bypass Alpine @submit.prevent)
                        $refs.quizForm.submit();
                    "
                >
                    
                    {{-- Teks berubah saat loading --}}
                    <span x-show="!isSubmitting">Ya, Saya Yakin</span>
                    <span x-show="isSubmitting" class="flex items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Memproses...
                    </span>
                </button>
            </div>
        </div>
    </div>
</form>

<script>
/**
 * Helper untuk menonaktifkan proteksi navigasi saat submit.
 * Pastikan file proteksi utama (event delegation / onbeforeunload) tidak
 * mematikan dirinya sendiri sejak page load.
 */
window.quizDisableNavigationProtection = function () {
    try { window.onbeforeunload = null; } catch (e) {}
    try { window._quizNavigationProtected = false; } catch (e) {}
};
</script>