<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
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

        $classes = $this->getAllClassNames();

        $schoolClasses = SchoolClass::withCount('students')
            ->orderBy('name')
            ->get();

        $classSummaries = $schoolClasses->map(fn (SchoolClass $c) => (object) [
            'class_name' => $c->name,
            'homeroom_teacher' => $c->homeroom_teacher,
            'total_students' => $c->students_count,
        ]);

        return view('admin.dashboard', compact('stats', 'latestActivities', 'classes', 'classSummaries'));
    }

    /**
     * Gabungkan daftar nama kelas dari master SchoolClass & data siswa.
     *
     * @return \Illuminate\Support\Collection<int, string>
     */
    protected function getAllClassNames()
    {
        $fromClasses = SchoolClass::pluck('name');
        $fromStudents = User::where('role', 'siswa')
            ->whereNotNull('class_name')
            ->where('class_name', '!=', '')
            ->distinct()
            ->pluck('class_name');

        return $fromClasses->merge($fromStudents)->unique()->sort()->values();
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

        $classes = $this->getAllClassNames();
        $schoolClasses = SchoolClass::withCount('students')->orderBy('name')->get();

        return view('admin.students.index', compact('students', 'search', 'class', 'classes', 'schoolClasses'));
    }

    public function storeClass(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:school_classes,name'],
            'homeroom_teacher' => ['nullable', 'string', 'max:255'],
        ]);

        SchoolClass::create([
            'name' => trim($validated['name']),
            'homeroom_teacher' => ! empty($validated['homeroom_teacher']) ? trim($validated['homeroom_teacher']) : null,
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', "Kelas {$validated['name']} berhasil ditambahkan.");
    }

    public function destroyClass(SchoolClass $schoolClass): RedirectResponse
    {
        $studentCount = $schoolClass->students()->count();
        if ($studentCount > 0) {
            return redirect()->route('admin.students.index')
                ->with('error', "Kelas {$schoolClass->name} masih memiliki {$studentCount} siswa. Hapus atau pindahkan siswa terlebih dahulu.");
        }

        $name = $schoolClass->name;
        $schoolClass->delete();

        return redirect()->route('admin.students.index')
            ->with('success', "Kelas {$name} berhasil dihapus.");
    }

    public function storeStudent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nis' => ['nullable', 'string', 'max:50', 'unique:users,nis'],
            'class_name' => ['required', 'string', 'max:100'],
            'gender' => ['nullable', 'in:L,P'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:4'],
        ]);

        $className = trim($validated['class_name']);
        SchoolClass::firstOrCreate(['name' => $className]);

        $nis = ! empty($validated['nis']) ? trim($validated['nis']) : $this->generateUniqueNis();
        $username = $this->generateUniqueUsername($validated['name'], $nis);

        User::create([
            'name' => trim($validated['name']),
            'username' => $username,
            'nis' => $nis,
            'class_name' => $className,
            'gender' => $validated['gender'] ?? 'L',
            'phone' => $validated['phone'] ?? null,
            'role' => 'siswa',
            'password' => Hash::make($validated['password'] ?? 'password'),
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', "Siswa {$validated['name']} berhasil ditambahkan ke kelas {$className}.");
    }

    /**
     * Import data Kelas & Siswa dari file Excel/CSV format Izzuddin.
     */
    public function importStudents(Request $request): RedirectResponse
    {
        $request->validate([
            'excel_file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120'],
            'default_class_name' => ['nullable', 'string', 'max:100'],
        ], [
            'excel_file.required' => 'Silakan pilih file Excel (.xlsx atau .csv) terlebih dahulu.',
            'excel_file.mimes' => 'File harus berformat .xlsx atau .csv.',
        ]);

        $file = $request->file('excel_file');
        $fallbackClass = trim((string) $request->input('default_class_name', ''));

        try {
            $rows = $this->excelService->readRows($file->getRealPath(), $file->getClientOriginalExtension());
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal membaca file: ' . $e->getMessage());
        }

        if (empty($rows)) {
            return back()->with('error', 'File Excel kosong.');
        }

        $currentClass = $fallbackClass !== '' ? $fallbackClass : null;
        if ($currentClass !== null) {
            SchoolClass::firstOrCreate(['name' => $currentClass]);
        }

        $classesCreated = 0;
        $studentsCreated = 0;
        $studentsSkipped = 0;
        $defaultPassword = Hash::make('password');

        foreach ($rows as $row) {
            $col0 = isset($row[0]) ? trim((string) $row[0]) : '';
            $col1 = isset($row[1]) ? trim((string) $row[1]) : '';
            $col2 = isset($row[2]) ? trim((string) $row[2]) : '';

            // Lewati baris kosong total
            if ($col0 === '' && $col1 === '' && $col2 === '') {
                continue;
            }

            // Lewati baris header kolom seperti "NO, NAMA LENGKAP"
            $upper0 = strtoupper($col0);
            $upper1 = strtoupper($col1);
            if ($upper0 === 'NO' || str_contains($upper1, 'NAMA LENGKAP') || $upper1 === 'NAMA SISWA') {
                continue;
            }

            // Deteksi baris header kelas, contoh: "X Al Farabi (Miranti Dwi Anggraini, S.Pd. - ...)"
            if ($col0 !== '' && ! is_numeric($col0) && $col1 === '') {
                $className = $col0;
                $homeroom = null;

                if (preg_match('/^(.+?)\s*\((.+)\)\s*$/u', $col0, $matches)) {
                    $className = trim($matches[1]);
                    $homeroom = trim($matches[2]);
                }

                $classRecord = SchoolClass::firstOrCreate(
                    ['name' => $className],
                    ['homeroom_teacher' => $homeroom]
                );

                if ($classRecord->wasRecentlyCreated) {
                    $classesCreated++;
                } elseif ($homeroom !== null && empty($classRecord->homeroom_teacher)) {
                    $classRecord->update(['homeroom_teacher' => $homeroom]);
                }

                $currentClass = $className;
                continue;
            }

            // Tentukan nama siswa & kelas
            $studentName = $col1 !== '' ? $col1 : (! is_numeric($col0) ? $col0 : '');
            $rowClass = $col2 !== '' ? $col2 : $currentClass;

            if ($studentName === '' || ! $rowClass) {
                continue;
            }

            SchoolClass::firstOrCreate(['name' => $rowClass]);

            // Cek duplikat berdasarkan nama & kelas (case-insensitive)
            $exists = User::where('role', 'siswa')
                ->where('class_name', $rowClass)
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($studentName)])
                ->exists();

            if ($exists) {
                $studentsSkipped++;
                continue;
            }

            $nis = $this->generateUniqueNis();
            $username = $this->generateUniqueUsername($studentName, $nis);

            User::create([
                'name' => $studentName,
                'username' => $username,
                'nis' => $nis,
                'class_name' => $rowClass,
                'role' => 'siswa',
                'password' => $defaultPassword,
            ]);

            $studentsCreated++;
        }

        $msg = "Import selesai: {$studentsCreated} siswa baru ditambahkan";
        if ($classesCreated > 0) {
            $msg .= ", {$classesCreated} kelas baru dibuat";
        }
        if ($studentsSkipped > 0) {
            $msg .= " ({$studentsSkipped} siswa sudah ada & dilewati)";
        }

        return redirect()->route('admin.students.index')->with('success', $msg . '.');
    }

    /**
     * Download contoh format Excel untuk Admin mengimpor Kelas & Siswa.
     */
    public function downloadStudentTemplate()
    {
        $rows = [
            ['NO', 'NAMA LENGKAP'],
            ['', ''],
            ['X Al Farabi (Miranti Dwi Anggraini, S.Pd. - Subur Santoso, S.Sos.I., M.Pd.)', ''],
            [1, 'Abdurrahman Azzaki'],
            [2, 'Farhan Ilyas'],
            ['NO', 'NAMA LENGKAP'],
            ['', ''],
            ['X Al Kindi (Rosidah, S.Pd. - Mar\'atun Na\'imah, M.Pd.)', ''],
            [1, 'Adinda Rivanny Putri'],
            [2, 'Ajeng Maulida'],
        ];

        $this->excelService->downloadXlsx($rows, 'template_import_kelas_dan_siswa_izzudin.xlsx');
    }

    protected function generateUniqueNis(): string
    {
        $prefix = date('Y');
        $seq = User::where('role', 'siswa')->count() + 1;

        do {
            $candidate = sprintf('%s%04d', $prefix, $seq);
            $seq++;
        } while (User::where('nis', $candidate)->orWhere('username', $candidate)->exists());

        return $candidate;
    }

    protected function generateUniqueUsername(string $name, string $fallback): string
    {
        $base = Str::slug($name, '.');
        if ($base === '') {
            $base = $fallback;
        }

        $username = $base;
        $suffix = 1;
        while (User::where('username', $username)->exists()) {
            $username = $base . $suffix;
            $suffix++;
        }

        return $username;
    }

    public function updateStudent(Request $request, User $student): RedirectResponse
    {
        abort_if($student->role !== 'siswa', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'string', 'max:50', Rule::unique('users', 'nis')->ignore($student->id)],
            'username' => ['nullable', 'string', 'max:100', Rule::unique('users', 'username')->ignore($student->id)],
            'class_name' => ['required', 'string', 'max:100'],
            'gender' => ['nullable', 'in:L,P'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:4'],
        ]);

        SchoolClass::firstOrCreate(['name' => trim($validated['class_name'])]);

        $data = [
            'name' => trim($validated['name']),
            'nis' => trim($validated['nis']),
            'username' => ! empty($validated['username']) ? trim($validated['username']) : $student->username,
            'class_name' => trim($validated['class_name']),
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

    /**
     * Unduh daftar kredensial login seluruh siswa (atau per kelas) dalam format Excel.
     */
    public function exportStudentCredentials(Request $request)
    {
        $class = trim((string) $request->query('class', ''));

        $students = User::where('role', 'siswa')
            ->when($class !== '' && $class !== 'all', fn ($q) => $q->where('class_name', $class))
            ->orderBy('class_name')
            ->orderBy('name')
            ->get(['name', 'class_name', 'username', 'nis']);

        $rows = [
            ['No', 'Kelas', 'Nama Lengkap Siswa', 'Username Login', 'NIS (Bisa untuk Login)', 'Password Default'],
        ];

        foreach ($students as $index => $st) {
            $rows[] = [
                $index + 1,
                $st->class_name ?? '-',
                $st->name,
                $st->username,
                $st->nis ?? '-',
                'password',
            ];
        }

        $slug = ($class !== '' && $class !== 'all') ? '_' . Str::slug($class, '_') : '_semua_kelas';
        $this->excelService->downloadXlsx($rows, 'kredensial_login_siswa' . $slug . '_izzudin.xlsx');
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

    /**
     * Import data akun Guru dari file Excel/CSV.
     */
    public function importTeachers(Request $request): RedirectResponse
    {
        $request->validate([
            'excel_file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120'],
        ], [
            'excel_file.required' => 'Silakan pilih file Excel (.xlsx atau .csv) terlebih dahulu.',
            'excel_file.mimes' => 'File harus berformat .xlsx atau .csv.',
        ]);

        $file = $request->file('excel_file');

        try {
            $rows = $this->excelService->readRows($file->getRealPath(), $file->getClientOriginalExtension());
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal membaca file: ' . $e->getMessage());
        }

        if (count($rows) <= 1) {
            return back()->with('error', 'File Excel kosong atau hanya berisi baris header.');
        }

        $header = array_map(fn ($col) => strtolower(trim((string) $col)), $rows[0]);
        $dataRows = array_slice($rows, 1);

        $colName = null;
        $colUsername = null;
        $colNip = null;
        $colEmail = null;
        $colPhone = null;
        $colPassword = null;

        foreach ($header as $idx => $h) {
            if ($colName === null && (str_contains($h, 'nama') || $h === 'guru')) {
                $colName = $idx;
            } elseif ($colUsername === null && (str_contains($h, 'username') || str_contains($h, 'user'))) {
                $colUsername = $idx;
            } elseif ($colNip === null && str_contains($h, 'nip')) {
                $colNip = $idx;
            } elseif ($colEmail === null && str_contains($h, 'email')) {
                $colEmail = $idx;
            } elseif ($colPhone === null && (str_contains($h, 'hp') || str_contains($h, 'telp') || str_contains($h, 'wa') || str_contains($h, 'phone'))) {
                $colPhone = $idx;
            } elseif ($colPassword === null && str_contains($h, 'pass')) {
                $colPassword = $idx;
            }
        }

        if ($colName === null) {
            $colName = 0;
            $colUsername = 1;
            $colNip = 2;
            $colEmail = 3;
            $colPhone = 4;
            $colPassword = 5;
        }

        $createdCount = 0;
        $skippedCount = 0;

        foreach ($dataRows as $row) {
            $name = isset($row[$colName]) ? trim((string) $row[$colName]) : '';
            if ($name === '' || strtoupper($name) === 'NO') {
                continue;
            }

            $rawUsername = ($colUsername !== null && isset($row[$colUsername])) ? trim((string) $row[$colUsername]) : '';
            $nip = ($colNip !== null && isset($row[$colNip])) ? trim((string) $row[$colNip]) : null;
            $email = ($colEmail !== null && isset($row[$colEmail])) ? trim((string) $row[$colEmail]) : null;
            $phone = ($colPhone !== null && isset($row[$colPhone])) ? trim((string) $row[$colPhone]) : null;
            $rawPass = ($colPassword !== null && isset($row[$colPassword])) ? trim((string) $row[$colPassword]) : '';

            // Skip jika guru dengan nama atau username yang sama sudah ada
            $existsByName = User::where('role', 'guru')
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->exists();
            $existsByUsername = $rawUsername !== '' && User::where('username', $rawUsername)->exists();
            $existsByEmail = ! empty($email) && User::where('email', $email)->exists();

            if ($existsByName || $existsByUsername) {
                $skippedCount++;
                continue;
            }

            $username = $rawUsername !== '' ? $rawUsername : $this->generateUniqueUsername($name, 'guru');
            $passwordPlain = $rawPass !== '' ? $rawPass : 'password';

            User::create([
                'name' => $name,
                'username' => $username,
                'nip' => $nip ?: null,
                'email' => (! empty($email) && ! $existsByEmail) ? $email : null,
                'phone' => $phone ?: null,
                'role' => 'guru',
                'password' => Hash::make($passwordPlain),
            ]);

            $createdCount++;
        }

        $msg = "Import guru selesai: {$createdCount} akun guru berhasil dibuat";
        if ($skippedCount > 0) {
            $msg .= " ({$skippedCount} data sudah ada & dilewati)";
        }

        return redirect()->route('admin.teachers.index')->with('success', $msg . '.');
    }

    /**
     * Download template Excel untuk import akun Guru.
     */
    public function downloadTeacherTemplate()
    {
        $rows = [
            ['Nama Lengkap & Gelar', 'Username Login (Opsional)', 'NIP (Opsional)', 'Email (Opsional)', 'No. HP (Opsional)', 'Password (Kosong = password)'],
            ['Miranti Dwi Anggraini, S.Pd.', 'miranti', '', 'miranti@izzuddin.sch.id', '081200000001', 'password'],
            ['Subur Santoso, S.Sos.I., M.Pd.', 'subur', '', 'subur@izzuddin.sch.id', '081200000002', ''],
            ['Rosidah, S.Pd.', '', '', '', '', ''],
        ];

        $this->excelService->downloadXlsx($rows, 'template_import_akun_guru_izzudin.xlsx');
    }

    /**
     * Unduh daftar kredensial login seluruh Guru dalam format Excel.
     */
    public function exportTeacherCredentials()
    {
        $teachers = User::where('role', 'guru')
            ->orderBy('name')
            ->get(['name', 'username', 'nip', 'email', 'phone']);

        $rows = [
            ['No', 'Nama Guru', 'Username Login', 'NIP', 'Email', 'No. HP', 'Password Default'],
        ];

        foreach ($teachers as $idx => $tg) {
            $rows[] = [
                $idx + 1,
                $tg->name,
                $tg->username,
                $tg->nip ?: '-',
                $tg->email ?: '-',
                $tg->phone ?: '-',
                'password (jika belum diubah)',
            ];
        }

        $this->excelService->downloadXlsx($rows, 'kredensial_login_guru_izzudin.xlsx');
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
