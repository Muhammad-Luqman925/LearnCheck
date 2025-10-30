<div class="bg-white rounded-xl shadow-sm p-6 ">
    <div class="flex justify-between items-center mb-4">
        <h2 class="font-semibold text-gray-800">Riwayat Kuis</h2>
        <a href="{{ route('mahasiswa.hasil-kuis') }}"
           class="text-sm text-[#2A8E9E] hover:underline">Lihat Semua</a>
    </div>

    <table class="w-full border-collapse">
        <thead>
            <tr class="border-b border-gray-200 text-sm text-gray-600 text-left">
                <th class="py-2">Tanggal</th>
                <th>Pertanyaan</th>
                <th>Status</th>
                <th>Tindakan</th>
            </tr>
        </thead>
        <tbody class="text-sm text-gray-700">
            @foreach ($summaryHistory ?? [
            ] as $item)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="py-2">{{ $item['tanggal'] }}</td>
                    <td>{{ $item['pertanyaan'] }}</td>
                    <td>
                        @if(Str::contains($item['status'], 'Miskonsepsi'))
                            <span class="text-yellow-600">{{ $item['status'] }}</span>
                        @elseif(Str::contains($item['status'], 'Selesai'))
                            <span class="text-green-600">{{ $item['status'] }}</span>
                        @else
                            <span class="text-gray-600">{{ $item['status'] }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-right">
                           <a href="{{ route('mahasiswa.hasil-kuis.detail', ['session' => $item['id']]) }}"

                            class="text-[#2A8E9E] hover:underline font-medium">
                            Detail
                            </a>
                        </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
