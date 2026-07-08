{{-- resources/views/partials/mahasiswa/result-topic-summary.blade.php --}}

@php
    // Hitung total skor dari semua topik
    $grandTotalScore = collect($topicAccumulatedScores)->sum('Skor_Akumulasi');
@endphp

{{-- 🔥 WRAPPER SAMA PERSIS DENGAN RINGKASAN HASIL PER MATERI (Agar Lebar dan Shadow Sama) --}}
<div class="max-w-6xl mx-auto px-4"> 
    <div class="bg-white shadow rounded-xl p-6 mb-10">
        
        {{-- Header dengan border-b seperti div utama Ringkasan Hasil --}}
        <h3 class="text-xl font-semibold mb-4 text-gray-800 border-b pb-2 text-center">
            Rangkuman Skor Kuis Per Topik
        </h3>

        {{-- Kontainer Tabel --}}
        <div class="max-w-xl mx-auto overflow-x-auto border border-gray-200 rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NO.</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NAMA TOPIK</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">SKOR AKUMULASI TOTAL</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php $no = 1; @endphp
                    @foreach ($topicAccumulatedScores as $result)
                        <tr> 
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $no++ }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $result['Nama_Topik'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-right text-gray-900">
                                {{ $result['Skor_Akumulasi'] }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            {{-- Baris Total Skor (Footer) --}}
            <div class="bg-gray-50 border-t border-gray-200 p-4 flex justify-between items-center text-sm font-bold">
                <div class="text-gray-700 uppercase tracking-wider">
                    TOTAL SKOR GLOBAL:
                </div>
                <div class="text-xl font-extrabold text-blue-600">
                    {{ $grandTotalScore }}
                </div>
            </div>
        </div> {{-- End Tabel Wrapper --}}
        
    </div>
</div>