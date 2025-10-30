<div class="mt-10 bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
    <div class="p-6">
        <h3 class="text-xl font-semibold text-[#2A8E9E] mb-6 text-center">
            Ringkasan Pemahaman Per Materi
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($record->quiz->topics as $topic)
                @php
                    $topicAnswers = $record->answers()
                        ->whereHas('question', fn ($q) => $q->where('topic_id', $topic->id))
                        ->get();

                    if ($topicAnswers->isEmpty()) continue;

                    $paham = $topicAnswers->where('is_correct_answer', true)->where('is_correct_reason', true)->count();
                    $miskonsepsi = $topicAnswers->where('is_correct_answer', false)->where('is_correct_reason', false)->count();
                    $parsial = $topicAnswers->where('is_correct_answer', true)->where('is_correct_reason', false)->count() +
                               $topicAnswers->where('is_correct_answer', false)->where('is_correct_reason', true)->count();

                    $summary = "Dalam materi ini terdapat $paham pemahaman benar, $parsial pemahaman parsial, dan $miskonsepsi miskonsepsi.";
                @endphp

                <div class="bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg p-5 shadow-sm hover:shadow-md transition mb-2">
                    <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">
                        {{ $topic->name }}
                    </h4>
                    <p class="text-sm text-gray-700 dark:text-gray-200 leading-relaxed">
                        {{ $summary }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</div>
