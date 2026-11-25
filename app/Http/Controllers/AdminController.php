<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\StudentPoint;
use App\Models\User;
use App\Services\ExcelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct(
        protected ExcelService $excelService
    ) {}

    public function dashboard(): View
    {
        $stats = [
            'total_students' => User::where('role', 'siswa')->count(),
            'total_teachers' => User::where('role', 'guru')->count(),
            'total_prestasi_points' => (int) StudentPoint::where('type', 'prestasi')->sum('points'),
            'total_pelanggaran_points' => (int) StudentPoint::where('type', 'pelanggaran')->sum('points'),
            'prestasi_count' => StudentPoint::where('type', 'prestasi')->count(),
            'pelanggaran_count' => StudentPoint::where('type', 'pelanggaran')->count(),
        ];

        $latestActivities = StudentPoint::with(['student', 'teacher'])
            ->latest('id')
            ->take(10)
            ->get();

        $classes = User::where('role', 'siswa')
            ->whereNotNull('class_name')
            ->where('class_name', '!=', '')
            ->distinct()
            ->pluck('class_name')
            ->sort()
            ->values();

        $classSummaries = User::where('role', 'siswa')
            ->whereNotNull('class_name')
            ->where('class_name', '!=', '')
            ->selectRaw('class_name, count(*) as total_students')
            ->groupBy('class_name')
            ->orderBy('class_name')
            ->get();

        return view('admin.dashboard', compact('stats', 'latestActivities', 'classes', 'classSummaries'));
    }

    // ==========================================
    // MANAJEMEN SISWA
    // ==========================================

    public function studentsIndex(Request $request): View
    {
        $search = $request->query('q');
        $class = $request->query('class');

        $students = User::where('role', 'siswa')
            ->withSum('prestasiPoints as total_prestasi', 'points')
            ->withSum('pelanggaranPoints as total_pelanggaran', 'points')
            ->when($class, fn ($q, $c) => $q->where('class_name', $c))
            ->when($search, function ($q, $s) {
                return $q->where(function ($sub) use ($s) {
                    $sub->where('name', 'like', "%{$s}%")
                        ->orWhere('nis', 'like', "%{$s}%");
                });
            })
            ->orderBy('class_name')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $classes = User::where('role', 'siswa')
            ->whereNotNull('class_name')
            ->distinct()
            ->pluck('class_name')
            ->sort()
            ->values();

        return view('admin.students.index', compact('students', 'search', 'class', 'classes'));
    }

    public function storeStudent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'string', 'max:50', 'unique:users,nis'],
            'class_name' => ['required', 'string', 'max:50'],
            'gender' => ['nullable', 'in:L,P'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:4'],
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['nis'], // username default NIS
            'nis' => $validated['nis'],
            'class_name' => $validated['class_name'],
            'gender' => $validated['gender'] ?? 'L',
            'phone' => $validated['phone'] ?? null,
            'role' => 'siswa',
            'password' => Hash::make($validated['password'] ?? 'password'),
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', "Siswa {$validated['name']} berhasil ditambahkan.");
    }

    public function updateStudent(Request $request, User $student): RedirectResponse
    {
        abort_if($student->role !== 'siswa', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'string', 'max:50', Rule::unique('users', 'nis')->ignore($student->id)],
            'class_name' => ['required', 'string', 'max:50'],
            'gender' => ['nullable', 'in:L,P'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:4'],
        ]);

        $data = [
            'name' => $validated['name'],
            'nis' => $validated['nis'],
            'username' => $validated['nis'],
            'class_name' => $validated['class_name'],
            'gender' => $validated['gender'] ?? 'L',
            'phone' => $validated['phone'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $student->update($data);

        return redirect()->route('admin.students.index')
            ->with('success', "Data siswa {$student->name} berhasil diperbarui.");
    }

    public function destroyStudent(User $student): RedirectResponse
    {
        abort_if($student->role !== 'siswa', 404);
        $name = $student->name;
        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', "Siswa {$name} berhasil dihapus.");
    }

    // ==========================================
    // MANAJEMEN GURU
    // ==========================================

    public function teachersIndex(): View
    {
        $teachers = User::where('role', 'guru')
            ->withCount('awardedPoints')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.teachers.index', compact('teachers'));
    }

    public function storeTeacher(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['nullable', 'email', 'unique:users,email'],
            'nip' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:4'],
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'nip' => $validated['nip'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'role' => 'guru',
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.teachers.index')
            ->with('success', "Guru {$validated['name']} berhasil ditambahkan.");
    }

    public function updateTeacher(Request $request, User $teacher): RedirectResponse
    {
        abort_if($teacher->role !== 'guru', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($teacher->id)],
            'email' => ['nullable', 'email', Rule::unique('users', 'email')->ignore($teacher->id)],
            'nip' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:4'],
        ]);

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'nip' => $validated['nip'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $teacher->update($data);

        return redirect()->route('admin.teachers.index')
            ->with('success', "Data guru {$teacher->name} berhasil diperbarui.");
    }

    public function destroyTeacher(User $teacher): RedirectResponse
    {
        abort_if($teacher->role !== 'guru', 404);
        $name = $teacher->name;
        $teacher->delete();

        return redirect()->route('admin.teachers.index')
            ->with('success', "Guru {$name} berhasil dihapus.");
    }

    // ==========================================
    // MASTER KATEGORI
    // ==========================================

    public function categoriesIndex(): View
    {
        $categories = Category::withCount('studentPoints')->orderBy('type')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:prestasi,pelanggaran'],
            'default_points' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:prestasi,pelanggaran'],
            'default_points' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    // ==========================================
    // EXPORT REKAP EXCEL
    // ==========================================

    public function exportReport(Request $request)
    {
        $type = $request->query('type', 'all'); // 'all', 'prestasi', 'pelanggaran'
        $class = $request->query('class'); // specific class or empty/'all'
        $format = $request->query('format', 'detail'); // 'detail' or 'summary'

        // 1. Rekapitulasi Ringkasan Santri Per Kelas (Total Prestasi, Pelanggaran, Saldo Poin)
        if ($format === 'summary') {
            $students = User::where('role', 'siswa')
                ->when($class && $class !== 'all', fn ($q) => $q->where('class_name', $class))
                ->withSum('prestasiPoints as total_prestasi', 'points')
                ->withSum('pelanggaranPoints as total_pelanggaran', 'points')
                ->orderBy('class_name')
                ->orderBy('name')
                ->get();

            $rows = [
                ['No', 'NIS', 'Nama Santri / Siswa', 'Kelas', 'Total Poin Prestasi (+)', 'Total Poin Pelanggaran (-)', 'Poin Bersih / Saldo', 'Keterangan Status'],
            ];

            foreach ($students as $index => $s) {
                $prestasi = (int) ($s->total_prestasi ?? 0);
                $pelanggaran = (int) ($s->total_pelanggaran ?? 0);
                $net = $prestasi - $pelanggaran;
                $status = $net >= 0 ? 'Baik / Berprestasi' : 'Perlu Pembinaan Khusus';

                $rows[] = [
                    $index + 1,
                    $s->nis ?? '-',
                    $s->name,
                    $s->class_name ?? '-',
                    $prestasi,
                    $pelanggaran,
                    $net,
                    $status,
                ];
            }

            $classSlug = ($class && $class !== 'all') ? '_' . Str::slug($class) : '_semua_kelas';
            $filename = 'rekap_ringkasan_santri' . $classSlug . '_' . now()->format('Ymd_His') . '.xlsx';
            $this->excelService->downloadXlsx($rows, $filename);
            return;
        }

        // 2. Rekapitulasi Detail Riwayat Catatan Poin
        $rows = [
            ['No', 'Tanggal', 'Tipe', 'NIS Siswa', 'Nama Siswa', 'Kelas', 'Judul Catatan', 'Poin', 'Guru Pencatat', 'Keterangan'],
        ];

        $points = StudentPoint::with(['student', 'teacher'])
            ->when($type !== 'all', fn ($q) => $q->where('type', $type))
            ->when($class && $class !== 'all', function ($q) use ($class) {
                $q->whereHas('student', fn ($sq) => $sq->where('class_name', $class));
            })
            ->orderBy('date', 'desc')
            ->get();

        foreach ($points as $index => $item) {
            $rows[] = [
                $index + 1,
                $item->date ? $item->date->format('Y-m-d') : '-',
                strtoupper($item->type),
                $item->student->nis ?? '-',
                $item->student->name ?? '-',
                $item->student->class_name ?? '-',
                $item->title,
                $item->points,
                $item->teacher->name ?? '-',
                $item->description ?? '',
            ];
        }

        $classSlug = ($class && $class !== 'all') ? '_' . Str::slug($class) : '_semua_kelas';
        $typeSlug = ($type !== 'all') ? '_' . $type : '';
        $filename = 'rekap_detail_poin' . $classSlug . $typeSlug . '_' . now()->format('Ymd_His') . '.xlsx';
        $this->excelService->downloadXlsx($rows, $filename);
    }
}
