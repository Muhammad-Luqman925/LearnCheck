<div class="mt-10 bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
    <div class="p-6">
        <h3 class="text-xl font-semibold text-[#2A8E9E] mb-6 text-center">
            Detail Jawaban Setiap Soal
        </h3>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-gray-800 dark:text-gray-200 border border-gray-300 dark:border-gray-700">
                <thead class="bg-[#2A8E9E] text-white">
                    <tr>
                        <th class="p-2 border border-gray-300 dark:border-gray-700 text-center">No</th>
                        <th class="p-2 border border-gray-300 dark:border-gray-700">Topik</th>
                        <th class="p-2 border border-gray-300 dark:border-gray-700">Pertanyaan</th>
                        <th class="p-2 border border-gray-300 dark:border-gray-700">Jawaban</th>
                        <th class="p-2 border border-gray-300 dark:border-gray-700">Alasan</th>
                        <th class="p-2 border border-gray-300 dark:border-gray-700 text-center">Keyakinan</th>
                        <th class="p-2 border border-gray-300 dark:border-gray-700 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($record->answers()->with('question.topic')->get() as $i => $ans)
                        @php
                            $isCorrect = $ans->is_correct_answer && $ans->is_correct_reason;
                            $status = $isCorrect ? 'Paham' : 'Miskonsepsi / Error';
                            $color = $isCorrect ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400';
                        @endphp
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                            <td class="p-2 border border-gray-300 dark:border-gray-700 text-center">{{ $i + 1 }}</td>
                            <td class="p-2 border border-gray-300 dark:border-gray-700">{{ $ans->question->topic->name ?? '-' }}</td>
                            <td class="p-2 border border-gray-300 dark:border-gray-700">{{ $ans->question->question_text }}</td>
                            <td class="p-2 border border-gray-300 dark:border-gray-700">{{ $ans->selected_answer }}</td>
                            <td class="p-2 border border-gray-300 dark:border-gray-700">{{ $ans->selected_reason }}</td>
                            <td class="p-2 border border-gray-300 dark:border-gray-700 text-center">
                                {{ $ans->confidence_concept }} / {{ $ans->confidence_reason }}
                            </td>
                            <td class="p-2 border border-gray-300 dark:border-gray-700 text-center font-semibold {{ $color }}">
                                {{ $status }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
