<section class="max-w-6xl mx-auto mt-10 bg-white shadow rounded-lg p-6">
    <h2 class="text-2xl font-semibold text-center mb-6">Hasil Kuis</h2>
    <div class="border-b-2 border-[#2A8E9E] w-16 mx-auto mb-6"></div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead class="bg-gray-50 text-gray-700">
                <tr>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Pertanyaan</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Tindakan</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($sessions as $session)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-3 text-gray-700">{{ $session['tanggal'] }}</td>
                        <td class="px-6 py-3 text-gray-700">{{ $session['jumlah_pertanyaan'] }}</td>

                        <td class="px-6 py-3">
                            @if ($session['status_color'] === 'green')
                                <span class="bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">
                                    ✅ {{ $session['status'] }}
                                </span>
                            @else
                                <span class="bg-yellow-100 text-yellow-700 text-xs font-semibold px-3 py-1 rounded-full">
                                    ⚠️ {{ $session['status'] }}
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-3 text-right">
                            <a href="{{ route('mahasiswa.hasil-kuis.detail', ['session' => $session['id']]) }}" 
                            class="text-[#2A8E9E] hover:underline font-medium">
                            Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                            Belum ada hasil kuis.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
