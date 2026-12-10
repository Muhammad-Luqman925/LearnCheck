<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Major;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MajorController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $majors = Major::query()
            ->withCount('classes')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('dosen.majors.index', compact('majors', 'search'));
    }

    public function create()
    {
        return view('dosen.majors.form', ['major' => new Major]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:majors,name'],
        ]);

        Major::create($validated);

        return redirect()->route('dosen.majors.index')
            ->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function edit(Major $major)
    {
        return view('dosen.majors.form', compact('major'));
    }

    public function update(Request $request, Major $major)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('majors', 'name')->ignore($major->id)],
        ]);

        $major->update($validated);

        return redirect()->route('dosen.majors.index')
            ->with('success', 'Jurusan berhasil diperbarui.');
    }

    public function destroy(Major $major)
    {
        $major->delete();

        return redirect()->route('dosen.majors.index')
            ->with('success', 'Jurusan berhasil dihapus.');
    }
}
