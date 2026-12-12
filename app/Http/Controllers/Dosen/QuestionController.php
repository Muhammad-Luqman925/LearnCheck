<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Imports\QuestionsImport;
use App\Models\Question;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\HeadingRowImport;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $topicId = $request->query('topic_id');
        $difficulty = $request->query('difficulty');

        $questions = Question::query()
            ->with('topic')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('question_text', 'like', "%{$search}%");
                });
            })
            ->when($topicId, fn ($q) => $q->where('topic_id', $topicId))
            ->when($difficulty, fn ($q) => $q->where('difficulty', $difficulty))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $topics = Topic::orderBy('name')->get();

        return view('dosen.questions.index', compact('questions', 'topics', 'search', 'topicId', 'difficulty'));
    }

    public function create()
    {
        $topics = Topic::orderBy('name')->get();

        return view('dosen.questions.form', [
            'question' => new Question(['is_active' => true, 'difficulty' => 'sedang']),
            'topics' => $topics,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateQuestion($request);
        Question::create($validated);

        return redirect()->route('dosen.questions.index')
            ->with('success', 'Soal berhasil ditambahkan.');
    }

    public function edit(Question $question)
    {
        $topics = Topic::orderBy('name')->get();

        return view('dosen.questions.form', compact('question', 'topics'));
    }

    public function update(Request $request, Question $question)
    {
        $validated = $this->validateQuestion($request);
        $question->update($validated);

        return redirect()->route('dosen.questions.index')
            ->with('success', 'Soal berhasil diperbarui.');
    }

    public function toggleActive(Question $question)
    {
        $question->update(['is_active' => ! $question->is_active]);

        return back()->with('success', 'Status soal berhasil diubah.');
    }

    public function destroy(Question $question)
    {
        $question->delete();

        return redirect()->route('dosen.questions.index')
            ->with('success', 'Soal berhasil dihapus.');
    }

    public function importForm()
    {
        return view('dosen.questions.import');
    }

    public function importStore(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ]);

        try {
            $file = $request->file('file');
            $headings = (new HeadingRowImport)->toArray($file)[0][0] ?? [];
            $headings = array_map(fn ($h) => strtolower(trim((string) $h)), $headings);

            $expected = [
                'topik', 'kode_soal', 'difficulty', 'pertanyaan',
                'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'jawaban_benar',
                'alasan_a', 'alasan_b', 'alasan_c', 'alasan_d', 'alasan_benar',
            ];

            $missing = array_diff($expected, $headings);
            if (! empty($missing)) {
                return back()->withErrors([
                    'file' => 'Kolom Excel tidak sesuai. Kolom yang kurang: ' . implode(', ', $missing),
                ]);
            }

            Excel::import(new QuestionsImport, $file);

            return redirect()->route('dosen.questions.index')
                ->with('success', 'Soal dari file Excel berhasil diimpor.');
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Import soal Excel gagal: ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            return back()->withErrors([
                'file' => 'Gagal mengimpor file Excel: ' . $e->getMessage(),
            ]);
        }
    }

    public function downloadSample()
    {
        $headers = [
            'topik', 'kode_soal', 'difficulty', 'pertanyaan',
            'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'jawaban_benar',
            'alasan_a', 'alasan_b', 'alasan_c', 'alasan_d', 'alasan_benar',
        ];

        $sample = [
            'Cermin Datar', 'CD1', 'mudah', 'Contoh pertanyaan tentang sifat bayangan cermin datar...',
            'Maya, tegak, sama besar', 'Nyata, terbalik, diperbesar', 'Maya, terbalik, diperkecil', 'Nyata, tegak, sama besar',
            'Maya, tegak, sama besar',
            'Jarak bayangan sama dengan jarak benda', 'Sinar pantul selalu mengumpul', 'Cermin datar memiliki fokus positif', 'Bayangan selalu di depan cermin',
            'Jarak bayangan sama dengan jarak benda',
        ];

        return response()->streamDownload(function () use ($headers, $sample) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            fputcsv($out, $sample);
            fclose($out);
        }, 'sample_soal_learncheck.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function validateQuestion(Request $request): array
    {
        $validated = $request->validate([
            'topic_id' => ['required', 'exists:topics,id'],
            'name' => ['required', 'string', 'max:255'],
            'difficulty' => ['required', Rule::in(['mudah', 'sedang', 'sulit'])],
            'question_text' => ['required', 'string'],
            'option_a' => ['nullable', 'string'],
            'option_b' => ['nullable', 'string'],
            'option_c' => ['nullable', 'string'],
            'option_d' => ['nullable', 'string'],
            'correct_answer_text' => ['required', 'string'],
            'reason_a' => ['nullable', 'string'],
            'reason_b' => ['nullable', 'string'],
            'reason_c' => ['nullable', 'string'],
            'reason_d' => ['nullable', 'string'],
            'correct_reason_text' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
