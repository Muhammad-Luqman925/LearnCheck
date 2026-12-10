<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Topic;
use Illuminate\Http\Request;

class TopicController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $topics = Topic::query()
            ->withCount('questions')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('dosen.topics.index', compact('topics', 'search'));
    }

    public function create()
    {
        return view('dosen.topics.form', ['topic' => new Topic(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'feedback' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Topic::create($validated);

        return redirect()->route('dosen.topics.index')
            ->with('success', 'Topik berhasil ditambahkan.');
    }

    public function edit(Topic $topic)
    {
        return view('dosen.topics.form', compact('topic'));
    }

    public function update(Request $request, Topic $topic)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'feedback' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $topic->update($validated);

        return redirect()->route('dosen.topics.index')
            ->with('success', 'Topik berhasil diperbarui.');
    }

    public function toggleActive(Topic $topic)
    {
        $topic->update(['is_active' => ! $topic->is_active]);

        return back()->with('success', 'Status topik berhasil diubah.');
    }

    public function destroy(Topic $topic)
    {
        $topic->delete();

        return redirect()->route('dosen.topics.index')
            ->with('success', 'Topik berhasil dihapus.');
    }
}
