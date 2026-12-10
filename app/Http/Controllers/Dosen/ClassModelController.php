<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Major;
use Illuminate\Http\Request;

class ClassModelController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $majorId = $request->query('major_id');

        $classes = ClassModel::query()
            ->with('major')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($majorId, fn ($q) => $q->where('major_id', $majorId))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $majors = Major::orderBy('name')->get();

        return view('dosen.classes.index', compact('classes', 'majors', 'search', 'majorId'));
    }

    public function create()
    {
        $majors = Major::orderBy('name')->get();

        return view('dosen.classes.form', [
            'classModel' => new ClassModel,
            'majors' => $majors,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'major_id' => ['required', 'exists:majors,id'],
        ]);

        ClassModel::create($validated);

        return redirect()->route('dosen.classes.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(ClassModel $class)
    {
        $majors = Major::orderBy('name')->get();

        return view('dosen.classes.form', [
            'classModel' => $class,
            'majors' => $majors,
        ]);
    }

    public function update(Request $request, ClassModel $class)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'major_id' => ['required', 'exists:majors,id'],
        ]);

        $class->update($validated);

        return redirect()->route('dosen.classes.index')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(ClassModel $class)
    {
        $class->delete();

        return redirect()->route('dosen.classes.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }
}
