<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $quizzes = Quiz::query()
            ->with('topics')
            ->withCount('sessions')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('access_code', 'like', "%{$search}%");
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('dosen.quizzes.index', compact('quizzes', 'search'));
    }

    public function create()
    {
        $topics = Topic::orderBy('name')->get();

        return view('dosen.quizzes.form', [
            'quiz' => new Quiz(['duration' => 600, 'is_active' => false]),
            'topics' => $topics,
            'selectedTopics' => [],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:180'],
            'is_active' => ['nullable', 'boolean'],
            'access_code' => ['nullable', 'string', 'max:20', 'unique:quizzes,access_code'],
            'topics' => ['required', 'array', 'min:1'],
            'topics.*' => ['exists:topics,id'],
        ]);

        $quiz = Quiz::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'duration' => (int) $validated['duration_minutes'] * 60,
            'is_active' => $request->boolean('is_active'),
            'access_code' => ! empty($validated['access_code'])
                ? strtoupper(trim($validated['access_code']))
                : strtoupper(Str::random(6)),
        ]);

        $quiz->topics()->sync($validated['topics']);

        return redirect()->route('dosen.quizzes.index')
            ->with('success', 'Kuis berhasil dibuat.');
    }

    public function edit(Quiz $quiz)
    {
        $topics = Topic::orderBy('name')->get();
        $selectedTopics = $quiz->topics()->pluck('topics.id')->toArray();

        return view('dosen.quizzes.form', compact('quiz', 'topics', 'selectedTopics'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:180'],
            'is_active' => ['nullable', 'boolean'],
            'access_code' => ['nullable', 'string', 'max:20', Rule::unique('quizzes', 'access_code')->ignore($quiz->id)],
            'topics' => ['required', 'array', 'min:1'],
            'topics.*' => ['exists:topics,id'],
        ]);

        $quiz->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'duration' => (int) $validated['duration_minutes'] * 60,
            'is_active' => $request->boolean('is_active'),
            'access_code' => ! empty($validated['access_code'])
                ? strtoupper(trim($validated['access_code']))
                : ($quiz->access_code ?: strtoupper(Str::random(6))),
        ]);

        $quiz->topics()->sync($validated['topics']);

        return redirect()->route('dosen.quizzes.index')
            ->with('success', 'Kuis berhasil diperbarui.');
    }

    public function toggleActive(Quiz $quiz)
    {
        $quiz->update(['is_active' => ! $quiz->is_active]);

        return back()->with('success', 'Status kuis berhasil diubah.');
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();

        return redirect()->route('dosen.quizzes.index')
            ->with('success', 'Kuis berhasil dihapus.');
    }
}
