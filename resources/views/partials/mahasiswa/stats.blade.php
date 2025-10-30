<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">

    <div class="bg-white rounded-xl p-4 shadow text-center">
        <h3 class="text-lg font-semibold text-gray-700">Total Kuis</h3>
        <p class="text-3xl font-bold text-teal-600 mt-2">{{ $totalKuis }}</p>
    </div>

    <div class="bg-white rounded-xl p-4 shadow text-center">
        <h3 class="text-lg font-semibold text-gray-700">Total Materi</h3>
        <p class="text-3xl font-bold text-teal-600 mt-2">{{ $totalMateri }}</p>
    </div>

    <div class="bg-white rounded-xl p-4 shadow text-center">
        <h3 class="text-lg font-semibold text-gray-700">Kuis Terakhir</h3>
        <p class="text-xl font text-gray-800 mt-2">{{ $lastQuizDate }}</p>
    </div>

</div>
