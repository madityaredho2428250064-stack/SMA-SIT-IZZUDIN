<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\StudentPoint;
use App\Models\User;
use App\Services\ExcelService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GuruController extends Controller
{
    public function __construct(
        protected ExcelService $excelService
    ) {}

    public function dashboard(): View
    {
        $teacher = Auth::user();

        $stats = [
            'my_inputs_count' => StudentPoint::where('teacher_id', $teacher->id)->count(),
            'total_students' => User::where('role', 'siswa')->count(),
            'total_prestasi_added' => StudentPoint::where('teacher_id', $teacher->id)->where('type', 'prestasi')->count(),
            'total_pelanggaran_added' => StudentPoint::where('teacher_id', $teacher->id)->where('type', 'pelanggaran')->count(),
        ];

        $schoolClasses = SchoolClass::withCount('students')
            ->orderBy('name')
            ->get();

        $myRecentInputs = StudentPoint::with(['student'])
            ->where('teacher_id', $teacher->id)
            ->latest('id')
            ->take(10)
            ->get();

        return view('guru.dashboard', compact('stats', 'schoolClasses', 'myRecentInputs'));
    }

    /**
     * Tampilkan semua poin yang diinput / kelola poin per kelas.
     */
    public function pointsIndex(Request $request): View
    {
        $type = $request->query('type');
        $class = $request->query('class');
        $search = $request->query('q');

        $query = StudentPoint::with(['student', 'teacher'])
            ->when($type, fn ($q, $t) => $q->where('type', $t))
            ->when($class, function ($q, $c) {
                return $q->whereHas('student', fn ($sq) => $sq->where('class_name', $c));
            })
            ->when($search, function ($q, $s) {
                return $q->where(function ($sub) use ($s) {
                    $sub->where('title', 'like', "%{$s}%")
                        ->orWhereHas('student', fn ($sq) => $sq->where('name', 'like', "%{$s}%")->orWhere('nis', 'like', "%{$s}%"));
                });
            })
            ->latest('date')
            ->latest('id');

        $points = $query->paginate(15)->withQueryString();

        $classes = $this->getAllClassNames();

        $classStudents = collect();
        $selectedClassInfo = null;
        if ($class) {
            $selectedClassInfo = SchoolClass::where('name', $class)->first();
            $classStudents = User::where('role', 'siswa')
                ->where('class_name', $class)
                ->withSum('prestasiPoints as total_prestasi', 'points')
                ->withSum('pelanggaranPoints as total_pelanggaran', 'points')
                ->orderBy('name')
                ->get();
        }

        return view('guru.points.index', compact('points', 'type', 'class', 'search', 'classes', 'classStudents', 'selectedClassInfo'));
    }

    /**
     * Form input manual poin gaya Excel (2 kolom: Poin Prestasi & Poin Pelanggaran).
     */
    public function createPoint(Request $request): View
    {
        $selectedClass = $request->query('class', '');
        $classes = $this->getAllClassNames();

        $students = User::where('role', 'siswa')
            ->select(['id', 'nis', 'name', 'class_name'])
            ->orderBy('class_name')
            ->orderBy('name')
            ->get();

        return view('guru.points.create', compact('students', 'classes', 'selectedClass'));
    }

    /**
     * Simpan input manual poin (mendukung pengisian kolom Prestasi, Pelanggaran, atau keduanya).
     */
    public function storePoint(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rows' => ['required', 'array', 'min:1'],
            'rows.*.student_id' => ['required', 'exists:users,id'],
            'rows.*.prestasi_points' => ['nullable', 'integer', 'min:0'],
            'rows.*.pelanggaran_points' => ['nullable', 'integer', 'min:0'],
            'rows.*.title' => ['nullable', 'string', 'max:255'],
            'rows.*.date' => ['required', 'date'],
            'rows.*.description' => ['nullable', 'string', 'max:1000'],
        ], [
            'rows.required' => 'Minimal harus ada 1 baris data yang diisi.',
            'rows.*.student_id.required' => 'Pilih siswa pada setiap baris.',
            'rows.*.student_id.exists' => 'Siswa tidak ditemukan dalam daftar resmi Admin.',
            'rows.*.date.required' => 'Kolom Tanggal wajib diisi.',
        ]);

        $rowErrors = [];
        foreach ($validated['rows'] as $index => $row) {
            $prestasi = (int) ($row['prestasi_points'] ?? 0);
            $pelanggaran = (int) ($row['pelanggaran_points'] ?? 0);
            if ($prestasi <= 0 && $pelanggaran <= 0) {
                $rowNumber = $index + 1;
                $rowErrors["rows.{$index}.prestasi_points"] = "Baris #{$rowNumber}: Isi minimal salah satu angka pada Poin Prestasi atau Poin Pelanggaran.";
            }
        }

        if (! empty($rowErrors)) {
            return back()->withInput()->withErrors($rowErrors);
        }

        $teacherId = Auth::id();
        $savedCount = 0;

        foreach ($validated['rows'] as $row) {
            $prestasi = (int) ($row['prestasi_points'] ?? 0);
            $pelanggaran = (int) ($row['pelanggaran_points'] ?? 0);
            $title = trim((string) ($row['title'] ?? ''));
            $desc = ! empty($row['description']) ? trim((string) $row['description']) : null;

            if ($prestasi > 0) {
                StudentPoint::create([
                    'student_id' => $row['student_id'],
                    'teacher_id' => $teacherId,
                    'type' => 'prestasi',
                    'title' => $title !== '' ? $title : 'Poin Prestasi',
                    'points' => $prestasi,
                    'date' => $row['date'],
                    'description' => $desc,
                ]);
                $savedCount++;
            }

            if ($pelanggaran > 0) {
                StudentPoint::create([
                    'student_id' => $row['student_id'],
                    'teacher_id' => $teacherId,
                    'type' => 'pelanggaran',
                    'title' => $title !== '' ? $title : 'Poin Pelanggaran',
                    'points' => $pelanggaran,
                    'date' => $row['date'],
                    'description' => $desc,
                ]);
                $savedCount++;
            }
        }

        return redirect()->route('guru.points.index')
            ->with('success', "Berhasil menyimpan {$savedCount} catatan poin siswa.");
    }

    /**
     * Form edit poin.
     */
    public function editPoint(StudentPoint $point): View
    {
        $students = User::where('role', 'siswa')->orderBy('class_name')->orderBy('name')->get();

        return view('guru.points.edit', compact('point', 'students'));
    }

    /**
     * Update poin.
     */
    public function updatePoint(Request $request, StudentPoint $point): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'type' => ['required', 'in:prestasi,pelanggaran'],
            'title' => ['required', 'string', 'max:255'],
            'points' => ['required', 'integer', 'min:1'],
            'date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $point->update([
            'student_id' => $validated['student_id'],
            'type' => $validated['type'],
            'title' => $validated['title'],
            'points' => (int) $validated['points'],
            'date' => $validated['date'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('guru.points.index', ['type' => $point->type])
            ->with('success', 'Data poin berhasil diperbarui.');
    }

    /**
     * Hapus poin.
     */
    public function destroyPoint(StudentPoint $point): RedirectResponse
    {
        $type = $point->type;
        $point->delete();

        return redirect()->route('guru.points.index', ['type' => $type])
            ->with('success', 'Catatan poin telah berhasil dihapus.');
    }

    /**
     * Halaman upload file Excel (2 kolom poin: Prestasi & Pelanggaran).
     */
    public function showUpload(Request $request): View
    {
        $selectedClass = $request->query('class', '');
        $schoolClasses = SchoolClass::withCount('students')->orderBy('name')->get();

        return view('guru.points.upload', compact('schoolClasses', 'selectedClass'));
    }

    /**
     * Proses file Excel yang diunggah oleh guru.
     * Mendukung 2 kolom poin sekaligus: Poin Prestasi & Poin Pelanggaran.
     */
    public function processUpload(Request $request): RedirectResponse
    {
        $request->validate([
            'excel_file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120'],
            'default_class' => ['nullable', 'string', 'max:100'],
        ], [
            'excel_file.required' => 'Silakan pilih file Excel (.xlsx atau .csv) terlebih dahulu.',
            'excel_file.mimes' => 'File harus berformat .xlsx atau .csv.',
        ]);

        $file = $request->file('excel_file');
        $defaultClass = trim((string) $request->input('default_class', ''));
        $extension = $file->getClientOriginalExtension();

        try {
            $rows = $this->excelService->readRows($file->getRealPath(), $extension);
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal memproses file: ' . $e->getMessage());
        }

        if (count($rows) <= 1) {
            return back()->with('error', 'File Excel kosong atau hanya berisi baris header.');
        }

        $header = array_map(fn ($col) => strtolower(trim((string) $col)), $rows[0]);
        $dataRows = array_slice($rows, 1);

        $colNis = null;
        $colName = null;
        $colClass = null;
        $colPrestasi = null;
        $colPelanggaran = null;
        $colTitle = null;
        $colDate = null;
        $colDesc = null;

        foreach ($header as $idx => $colHeader) {
            if ($colNis === null && (str_contains($colHeader, 'nis') || str_contains($colHeader, 'induk'))) {
                $colNis = $idx;
            } elseif ($colName === null && (str_contains($colHeader, 'nama siswa') || str_contains($colHeader, 'nama santri') || str_contains($colHeader, 'nama lengkap') || $colHeader === 'nama')) {
                $colName = $idx;
            } elseif ($colClass === null && (str_contains($colHeader, 'kelas') || str_contains($colHeader, 'tingkat') || str_contains($colHeader, 'rombel'))) {
                $colClass = $idx;
            } elseif ($colPrestasi === null && (str_contains($colHeader, 'prestasi') && (str_contains($colHeader, 'poin') || str_contains($colHeader, 'nilai') || str_contains($colHeader, 'skor') || $colHeader === 'prestasi'))) {
                $colPrestasi = $idx;
            } elseif ($colPelanggaran === null && (str_contains($colHeader, 'pelanggaran') && (str_contains($colHeader, 'poin') || str_contains($colHeader, 'nilai') || str_contains($colHeader, 'skor') || $colHeader === 'pelanggaran'))) {
                $colPelanggaran = $idx;
            } elseif ($colTitle === null && (str_contains($colHeader, 'judul') || str_contains($colHeader, 'catatan') || str_contains($colHeader, 'kegiatan') || str_contains($colHeader, 'keterangan'))) {
                $colTitle = $idx;
            } elseif ($colDate === null && (str_contains($colHeader, 'tanggal') || str_contains($colHeader, 'tgl') || str_contains($colHeader, 'date'))) {
                $colDate = $idx;
            } elseif ($colDesc === null && (str_contains($colHeader, 'deskripsi') || str_contains($colHeader, 'rincian'))) {
                $colDesc = $idx;
            }
        }

        // Fallback posisi kolom standar 7 kolom:
        // No | Nama Siswa | Kelas | Poin Prestasi | Poin Pelanggaran | Judul Catatan / Keterangan | Tanggal
        if ($colName === null && $colNis === null) {
            $colName = 1;
            $colClass = 2;
            $colPrestasi = 3;
            $colPelanggaran = 4;
            $colTitle = 5;
            $colDate = 6;
        } elseif ($colPrestasi === null && $colPelanggaran === null) {
            $colPrestasi = 3;
            $colPelanggaran = 4;
        }

        // Lookup cepat siswa resmi yang sudah didaftarkan Admin
        $allStudents = User::where('role', 'siswa')->get(['id', 'nis', 'name', 'class_name']);
        $studentsByNis = [];
        $studentsByNameClass = [];
        $studentsByName = [];

        foreach ($allStudents as $st) {
            if (! empty($st->nis)) {
                $studentsByNis[trim($st->nis)] = $st->id;
            }
            $normName = mb_strtolower(trim($st->name));
            $normClass = mb_strtolower(trim((string) $st->class_name));
            $studentsByNameClass[$normName . '|' . $normClass] = $st->id;
            if (! isset($studentsByName[$normName])) {
                $studentsByName[$normName] = $st->id;
            }
        }

        $prestasiCount = 0;
        $pelanggaranCount = 0;
        $errorLogs = [];
        $teacherId = Auth::id();

        foreach ($dataRows as $index => $row) {
            $rowNumber = $index + 2;

            $nis = ($colNis !== null && isset($row[$colNis])) ? trim((string) $row[$colNis]) : '';
            $studentName = ($colName !== null && isset($row[$colName])) ? trim((string) $row[$colName]) : '';
            $studentClass = ($colClass !== null && isset($row[$colClass])) ? trim((string) $row[$colClass]) : $defaultClass;
            $rawPrestasi = ($colPrestasi !== null && isset($row[$colPrestasi])) ? trim((string) $row[$colPrestasi]) : '';
            $rawPelanggaran = ($colPelanggaran !== null && isset($row[$colPelanggaran])) ? trim((string) $row[$colPelanggaran]) : '';
            $title = ($colTitle !== null && isset($row[$colTitle])) ? trim((string) $row[$colTitle]) : '';
            $rawDate = ($colDate !== null && isset($row[$colDate])) ? trim((string) $row[$colDate]) : '';
            $description = ($colDesc !== null && isset($row[$colDesc])) ? trim((string) $row[$colDesc]) : null;

            $prestasiPts = $this->parsePointInteger($rawPrestasi);
            $pelanggaranPts = $this->parsePointInteger($rawPelanggaran);

            // Lewati baris kosong atau baris siswa yang belum diisi poin prestasi maupun pelanggarannya
            if (($nis === '' && $studentName === '') || ($prestasiPts <= 0 && $pelanggaranPts <= 0)) {
                continue;
            }

            // Cari siswa dari data resmi Admin (NIS -> Nama+Kelas -> Nama)
            $studentId = $this->findRegisteredStudentId(
                $nis,
                $studentName,
                $studentClass,
                $studentsByNis,
                $studentsByNameClass,
                $studentsByName
            );

            if ($studentId === null) {
                $label = $studentName !== '' ? $studentName : "NIS {$nis}";
                $kelasInfo = $studentClass !== '' ? " (Kelas: {$studentClass})" : '';
                $errorLogs[] = "Baris {$rowNumber}: Siswa '{$label}'{$kelasInfo} tidak terdaftar di data Admin. Pastikan nama & kelas sesuai.";
                continue;
            }

            $formattedDate = now()->toDateString();
            if ($rawDate !== '') {
                try {
                    $formattedDate = Carbon::parse($rawDate)->toDateString();
                } catch (\Throwable $e) {
                    $formattedDate = now()->toDateString();
                }
            }

            if ($prestasiPts > 0) {
                StudentPoint::create([
                    'student_id' => $studentId,
                    'teacher_id' => $teacherId,
                    'type' => 'prestasi',
                    'title' => $title !== '' ? $title : 'Poin Prestasi',
                    'points' => $prestasiPts,
                    'date' => $formattedDate,
                    'description' => $description,
                ]);
                $prestasiCount++;
            }

            if ($pelanggaranPts > 0) {
                StudentPoint::create([
                    'student_id' => $studentId,
                    'teacher_id' => $teacherId,
                    'type' => 'pelanggaran',
                    'title' => $title !== '' ? $title : 'Poin Pelanggaran',
                    'points' => $pelanggaranPts,
                    'date' => $formattedDate,
                    'description' => $description,
                ]);
                $pelanggaranCount++;
            }
        }

        $totalImported = $prestasiCount + $pelanggaranCount;
        $message = "Berhasil mengimpor {$totalImported} data poin ({$prestasiCount} Prestasi, {$pelanggaranCount} Pelanggaran).";

        if (! empty($errorLogs)) {
            return redirect()->route('guru.points.index', ['class' => $defaultClass ?: null])
                ->with('success', $message)
                ->with('import_errors', $errorLogs);
        }

        return redirect()->route('guru.points.index', ['class' => $defaultClass ?: null])
            ->with('success', $message);
    }

    /**
     * Download template Excel untuk guru (sudah ada kolom Poin Prestasi & Poin Pelanggaran).
     * Jika ?class=... diisi, daftar seluruh siswa kelas tersebut langsung diisikan.
     */
    public function downloadTemplate(Request $request)
    {
        $class = trim((string) $request->query('class', ''));

        $rows = [
            ['No', 'Nama Siswa', 'Kelas', 'Poin Prestasi', 'Poin Pelanggaran', 'Judul Catatan / Keterangan', 'Tanggal (YYYY-MM-DD)'],
        ];

        if ($class !== '') {
            $students = User::where('role', 'siswa')
                ->where('class_name', $class)
                ->orderBy('name')
                ->get(['name', 'class_name']);

            foreach ($students as $idx => $st) {
                $rows[] = [
                    $idx + 1,
                    $st->name,
                    $st->class_name,
                    '',
                    '',
                    '',
                    now()->toDateString(),
                ];
            }

            $filename = 'template_poin_' . Str::slug($class, '_') . '_izzudin.xlsx';
            $this->excelService->downloadXlsx($rows, $filename);
            return;
        }

        // Template contoh umum jika belum memilih kelas spesifik
        $sampleStudents = User::where('role', 'siswa')->orderBy('class_name')->orderBy('name')->take(3)->get();
        if ($sampleStudents->isNotEmpty()) {
            foreach ($sampleStudents as $idx => $st) {
                $isFirst = $idx === 0;
                $isSecond = $idx === 1;
                $rows[] = [
                    $idx + 1,
                    $st->name,
                    $st->class_name,
                    $isFirst ? 50 : '',
                    $isSecond ? 10 : '',
                    $isFirst ? 'Juara 1 Lomba Tahfidz' : ($isSecond ? 'Terlambat Masuk Kelas' : ''),
                    now()->toDateString(),
                ];
            }
        } else {
            $rows[] = [1, 'Abdurrahman Azzaki', 'X Al Farabi', 50, '', 'Juara 1 Lomba Tahfidz', now()->toDateString()];
            $rows[] = [2, 'Farhan Ilyas', 'X Al Farabi', '', 10, 'Terlambat Masuk Kelas', now()->toDateString()];
        }

        $this->excelService->downloadXlsx($rows, 'template_upload_poin_izzudin.xlsx');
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

    protected function parsePointInteger(string $raw): int
    {
        $digits = preg_replace('/[^0-9]/', '', $raw);

        return $digits !== '' ? (int) $digits : 0;
    }

    /**
     * @param  array<string, int>  $studentsByNis
     * @param  array<string, int>  $studentsByNameClass
     * @param  array<string, int>  $studentsByName
     */
    protected function findRegisteredStudentId(
        string $nis,
        string $name,
        string $className,
        array $studentsByNis,
        array $studentsByNameClass,
        array $studentsByName
    ): ?int {
        if ($nis !== '' && isset($studentsByNis[$nis])) {
            return $studentsByNis[$nis];
        }

        $normName = mb_strtolower(trim($name));
        if ($normName === '') {
            return null;
        }

        $normClass = mb_strtolower(trim($className));
        if ($normClass !== '' && isset($studentsByNameClass[$normName . '|' . $normClass])) {
            return $studentsByNameClass[$normName . '|' . $normClass];
        }

        return $studentsByName[$normName] ?? null;
    }
}
