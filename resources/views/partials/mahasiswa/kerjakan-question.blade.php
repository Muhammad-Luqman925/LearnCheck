{{-- 🧭 Nonaktifkan popup bawaan browser --}}
<script>
window.onbeforeunload = null;
</script>

<form 
    x-data="{ showConfirm: false }"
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
        <button  
    type="submit"
    class="quiz-safe bg-[#2A8E9E] hover:bg-[#237a88] text-white font-medium px-6 py-2 rounded-md transition-all">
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
                <button 
                    type="button"
                    @click="showConfirm = false"
                    class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-400">
                    Batal
                </button>

                <button 
                    type="button"
                    @click="$refs.quizForm.submit()"
                    class="quiz-safe bg-[#2A8E9E] text-white px-4 py-2 rounded-md hover:bg-[#237a88]">
                    Ya, Saya Yakin
                </button>
            </div>
        </div>
    </div>
</form>
