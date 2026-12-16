<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Imports\MahasiswaImport;
use App\Models\ClassModel;
use App\Models\Major;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $university = $request->query('university');
        $majorId = $request->query('major_id');
        $classId = $request->query('class_id');

        $students = User::query()
            ->where('role', 'mahasiswa')
            ->with(['major', 'class'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($university, fn ($q) => $q->where('university', $university))
            ->when($majorId, fn ($q) => $q->where('major_id', $majorId))
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $universities = User::where('role', 'mahasiswa')
            ->whereNotNull('university')
            ->where('university', '!=', '')
            ->distinct()
            ->orderBy('university')
            ->pluck('university');

        $majors = Major::orderBy('name')->get();
        $classes = $majorId
            ? ClassModel::where('major_id', $majorId)->orderBy('name')->get()
            : ClassModel::orderBy('name')->get();

        return view('dosen.mahasiswa.index', compact(
            'students',
            'universities',
            'majors',
            'classes',
            'search',
            'university',
            'majorId',
            'classId'
        ));
    }

    public function create()
    {
        $majors = Major::orderBy('name')->get();
        $classes = ClassModel::orderBy('name')->get();

        return view('dosen.mahasiswa.form', [
            'student' => new User(['role' => 'mahasiswa']),
            'majors' => $majors,
            'classes' => $classes,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'nim' => ['required', 'string', 'max:50', 'unique:users,nim'],
            'university' => ['nullable', 'string', 'max:255'],
            'major_id' => ['nullable', 'exists:majors,id'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'nim' => trim($validated['nim']),
            'university' => $validated['university'] ?? null,
            'major_id' => $validated['major_id'] ?? null,
            'class_id' => $validated['class_id'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'mahasiswa',
        ]);

        return redirect()->route('dosen.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(User $mahasiswa)
    {
        abort_unless($mahasiswa->isMahasiswa(), 404);

        $majors = Major::orderBy('name')->get();
        $classes = ClassModel::orderBy('name')->get();

        return view('dosen.mahasiswa.form', [
            'student' => $mahasiswa,
            'majors' => $majors,
            'classes' => $classes,
        ]);
    }

    public function update(Request $request, User $mahasiswa)
    {
        abort_unless($mahasiswa->isMahasiswa(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($mahasiswa->id)],
            'nim' => ['required', 'string', 'max:50', Rule::unique('users', 'nim')->ignore($mahasiswa->id)],
            'university' => ['nullable', 'string', 'max:255'],
            'major_id' => ['nullable', 'exists:majors,id'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $payload = [
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'nim' => trim($validated['nim']),
            'university' => $validated['university'] ?? null,
            'major_id' => $validated['major_id'] ?? null,
            'class_id' => $validated['class_id'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $mahasiswa->update($payload);

        return redirect()->route('dosen.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(User $mahasiswa)
    {
        abort_unless($mahasiswa->isMahasiswa(), 404);
        $mahasiswa->delete();

        return redirect()->route('dosen.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    public function importForm()
    {
        return view('dosen.mahasiswa.import');
    }

    public function importStore(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        Excel::import(new MahasiswaImport(), $request->file('file'));

        return redirect()->route('dosen.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diimpor dari Excel/CSV.');
    }

    public function downloadSample()
    {
        $csv = implode("\n", [
            'nama,nim,email,institusi,jurusan,kelas,password',
            'Ahmad Fauzi,2025099,ahmad@learncheck.test,Universitas Mulawarman,Pendidikan Fisika,Fisika A 2025,password123',
            'Siti Aisyah,2025100,siti@learncheck.test,Universitas Mulawarman,Pendidikan Fisika,Fisika B 2025,',
        ]);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_import_mahasiswa.csv"',
        ]);
    }
}
