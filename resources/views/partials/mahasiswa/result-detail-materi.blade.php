{{-- resources/views/partials/mahasiswa/result-detail-materi.blade.php --}}
<div class="max-w-6xl mx-auto my-10 px-4">
    <div class="bg-white shadow rounded-xl p-6">
        <h3 class="text-xl font-semibold mb-4 text-gray-800 border-b pb-2 text-center">
            📘 Ringkasan Hasil Per Materi
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse ($topicResults as $topic)
                <div class="bg-gray-50 rounded-lg p-5 shadow-sm hover:shadow-md transition">
                    {{-- 🔹 Header Materi --}}
                    <div class="flex justify-between items-start mb-3">
                        <h4 class="font-semibold text-gray-800 text-lg">{{ $topic['name'] }}</h4>
                        <span class="px-3 py-1 text-xs font-semibold rounded-md 
                            @php
                                $dominant = strtolower(Str::slug($topic['summary']));
                                $color = Str::contains($dominant, 'paham stabil') ? 'green' :
                                    (Str::contains($dominant, 'paham belum mantap') ? 'lime' :
                                    (Str::contains($dominant, 'error') ? 'yellow' :
                                    (Str::contains($dominant, 'lemah') ? 'orange' :
                                    (Str::contains($dominant, 'kuat') ? 'red' : 'gray'))));
                            @endphp
                            bg-{{ $color }}-100 text-{{ $color }}-800">
                            {{ $topic['summary_status'] ?? $topic['summary'] ?? 'Tidak Diketahui' }}
                        </span>
                    </div>

                    {{-- 🔹 Daftar Soal & Feedback --}}
                    <table class="w-full text-sm border-collapse">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="border p-2 text-left w-12">No</th>
                                <th class="border p-2 text-left">Status</th>
                                <th class="border p-2 text-left">Feedback</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($topic['details'] ?? [] as $soal)
                                @php
                                    $label = strtolower($soal['status']);
                                    $color = match (true) {
                                        str_contains($label, 'stabil') => 'green',
                                        str_contains($label, 'mantap') => 'lime',
                                        str_contains($label, 'error') => 'yellow',
                                        str_contains($label, 'lemah') => 'orange',
                                        str_contains($label, 'kuat') => 'red',
                                        default => 'gray',
                                    };
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="border p-2 text-center">{{ $soal['no'] }}</td>
                                    <td class="border p-2">
                                        <span class="inline-block px-2 py-1 rounded-md text-xs font-semibold 
                                            bg-{{ $color }}-100 text-{{ $color }}-800">
                                            {{ $soal['status'] }}
                                        </span>
                                    </td>
                                    <td class="border p-2 text-gray-700">{{ $soal['feedback'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- 🔹 Ringkasan singkat --}}
                    <div class="mt-3 text-sm text-gray-700 italic">
                        💬 {{ $topic['summary_feedback'] ?? $topic['summary'] ?? 'Belum ada ringkasan materi.' }}
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500 italic col-span-2">
                    Belum ada data hasil per topik.
                </p>
            @endforelse
        </div>

        <p class="text-xs text-gray-500 mt-4 italic text-center">
            * Warna hijau menunjukkan pemahaman baik, kuning error/lucky guess, oranye miskonsepsi lemah, merah miskonsepsi kuat.
        </p>
    </div>
</div>
