<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\StudentPoint;
use App\Models\User;
use App\Services\ExcelService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        $myRecentInputs = StudentPoint::with(['student', 'category'])
            ->where('teacher_id', $teacher->id)
            ->latest('id')
            ->take(10)
            ->get();

        return view('guru.dashboard', compact('stats', 'myRecentInputs'));
    }

    /**
     * Tampilkan semua poin yang diinput / kelola poin.
     */
    public function pointsIndex(Request $request): View
    {
        $type = $request->query('type'); // 'prestasi' or 'pelanggaran'
        $class = $request->query('class');
        $search = $request->query('q');

        $query = StudentPoint::with(['student', 'teacher', 'category'])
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

        $classes = User::where('role', 'siswa')
            ->whereNotNull('class_name')
            ->distinct()
            ->pluck('class_name')
            ->sort()
            ->values();

        return view('guru.points.index', compact('points', 'type', 'class', 'search', 'classes'));
    }

    /**
     * Form input manual poin prestasi / pelanggaran.
     */
    public function createPoint(Request $request): View
    {
        $defaultType = $request->query('type', 'prestasi');
        $students = User::where('role', 'siswa')->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('guru.points.create', compact('students', 'categories', 'defaultType'));
    }

    /**
     * Simpan input manual poin.
     */
    public function storePoint(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'type' => ['required', 'in:prestasi,pelanggaran'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'points' => ['required', 'integer', 'min:1'],
            'date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        StudentPoint::create([
            'student_id' => $validated['student_id'],
            'teacher_id' => Auth::id(),
            'category_id' => $validated['category_id'] ?? null,
            'type' => $validated['type'],
            'title' => $validated['title'],
            'points' => (int) $validated['points'],
            'date' => $validated['date'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('guru.points.index', ['type' => $validated['type']])
            ->with('success', 'Poin ' . $validated['type'] . ' siswa berhasil dicatat.');
    }

    /**
     * Form edit poin.
     */
    public function editPoint(StudentPoint $point): View
    {
        $students = User::where('role', 'siswa')->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('guru.points.edit', compact('point', 'students', 'categories'));
    }

    /**
     * Update poin.
     */
    public function updatePoint(Request $request, StudentPoint $point): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'type' => ['required', 'in:prestasi,pelanggaran'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'points' => ['required', 'integer', 'min:1'],
            'date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $point->update([
            'student_id' => $validated['student_id'],
            'category_id' => $validated['category_id'] ?? null,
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
     * Halaman upload file Excel.
     */
    public function showUpload(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('guru.points.upload', compact('categories'));
    }

    /**
     * Proses file Excel yang diunggah oleh guru.
     */
    public function processUpload(Request $request): RedirectResponse
    {
        $request->validate([
            'excel_file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120'], // Max 5MB
            'type' => ['required', 'in:prestasi,pelanggaran'],
        ], [
            'excel_file.required' => 'Silakan pilih file Excel (.xlsx atau .csv) terlebih dahulu.',
            'excel_file.mimes' => 'File harus berformat .xlsx atau .csv.',
        ]);

        $file = $request->file('excel_file');
        $type = $request->input('type');
        $extension = $file->getClientOriginalExtension();

        try {
            $rows = $this->excelService->readRows($file->getRealPath(), $extension);
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal memproses file: ' . $e->getMessage());
        }

        if (count($rows) <= 1) {
            return back()->with('error', 'File Excel kosong atau hanya berisi baris header.');
        }

        // Ambil header baris ke-0 dan lewati
        $header = array_map(fn ($col) => strtolower(trim((string) $col)), $rows[0]);
        $dataRows = array_slice($rows, 1);

        // Deteksi kolom secara cerdas berdasarkan nama header
        $colNis = null;
        $colName = null;
        $colClass = null;
        $colTitle = null;
        $colPoints = null;
        $colDate = null;
        $colDesc = null;

        foreach ($header as $idx => $colHeader) {
            if ($colNis === null && (str_contains($colHeader, 'nis') || str_contains($colHeader, 'induk'))) {
                $colNis = $idx;
            } elseif ($colName === null && (str_contains($colHeader, 'nama siswa') || str_contains($colHeader, 'nama santri') || $colHeader === 'nama')) {
                $colName = $idx;
            } elseif ($colClass === null && (str_contains($colHeader, 'kelas') || str_contains($colHeader, 'tingkat') || str_contains($colHeader, 'rombel'))) {
                $colClass = $idx;
            } elseif ($colTitle === null && (str_contains($colHeader, 'prestasi') || str_contains($colHeader, 'pelanggaran') || str_contains($colHeader, 'judul') || str_contains($colHeader, 'kegiatan') || str_contains($colHeader, 'catatan'))) {
                $colTitle = $idx;
            } elseif ($colPoints === null && (str_contains($colHeader, 'poin') || str_contains($colHeader, 'nilai') || str_contains($colHeader, 'skor') || str_contains($colHeader, 'point'))) {
                $colPoints = $idx;
            } elseif ($colDate === null && (str_contains($colHeader, 'tanggal') || str_contains($colHeader, 'tgl') || str_contains($colHeader, 'date'))) {
                $colDate = $idx;
            } elseif ($colDesc === null && (str_contains($colHeader, 'keterangan') || str_contains($colHeader, 'ket') || str_contains($colHeader, 'deskripsi') || str_contains($colHeader, 'catatan tambahan'))) {
                $colDesc = $idx;
            }
        }

        // Fallback jika nama header tidak terdeteksi otomatis
        if ($colNis === null || $colTitle === null || $colPoints === null) {
            $colCount = count($header);
            if ($colCount >= 7) {
                // Format lengkap 7 kolom: NIS, Nama, Kelas, Judul, Poin, Tanggal, Keterangan
                $colNis = 0;
                $colName = 1;
                $colClass = 2;
                $colTitle = 3;
                $colPoints = 4;
                $colDate = 5;
                $colDesc = 6;
            } elseif ($colCount >= 6) {
                // Format 6 kolom: NIS, Nama, Kelas, Judul, Poin, Tanggal
                $colNis = 0;
                $colName = 1;
                $colClass = 2;
                $colTitle = 3;
                $colPoints = 4;
                $colDate = 5;
            } else {
                // Format ringkas 5 kolom: NIS, Judul, Poin, Tanggal, Keterangan
                $colNis = 0;
                $colName = null;
                $colClass = null;
                $colTitle = 1;
                $colPoints = 2;
                $colDate = 3;
                $colDesc = 4;
            }
        }

        $successCount = 0;
        $errorLogs = [];
        $teacherId = Auth::id();

        // Siapkan mapping NIS ke user_id untuk performa cepat
        $studentsByNis = User::where('role', 'siswa')
            ->whereNotNull('nis')
            ->pluck('id', 'nis')
            ->toArray();

        foreach ($dataRows as $index => $row) {
            $rowNumber = $index + 2; // baris ke-2 di Excel (karena baris 1 adalah header)

            $nis = isset($row[$colNis]) ? trim((string) $row[$colNis]) : '';
            $studentName = ($colName !== null && isset($row[$colName])) ? trim((string) $row[$colName]) : '';
            $studentClass = ($colClass !== null && isset($row[$colClass])) ? trim((string) $row[$colClass]) : '';
            $title = isset($row[$colTitle]) ? trim((string) $row[$colTitle]) : '';
            $points = isset($row[$colPoints]) ? (int) trim((string) $row[$colPoints]) : 0;
            $rawDate = ($colDate !== null && isset($row[$colDate])) ? trim((string) $row[$colDate]) : '';
            $description = ($colDesc !== null && isset($row[$colDesc])) ? trim((string) $row[$colDesc]) : null;

            // Lewati jika baris kosong total
            if (empty($nis) && empty($title)) {
                continue;
            }

            // Validasi NIS siswa
            if (empty($nis)) {
                $errorLogs[] = "Baris $rowNumber: NIS siswa tidak boleh kosong.";
                continue;
            }

            // Jika siswa belum terdaftar, tapi Nama dan Kelas ada di file Excel -> Otomatis daftarkan!
            if (! isset($studentsByNis[$nis])) {
                if (! empty($studentName)) {
                    $newStudent = User::create([
                        'name' => $studentName,
                        'username' => $nis,
                        'nis' => $nis,
                        'class_name' => $studentClass ?: 'Umum',
                        'role' => 'siswa',
                        'password' => \Illuminate\Support\Facades\Hash::make('password'),
                    ]);
                    $studentsByNis[$nis] = $newStudent->id;
                } else {
                    $errorLogs[] = "Baris $rowNumber: Santri dengan NIS '$nis' belum terdaftar. Mohon isi kolom Nama Siswa dan Kelas agar otomatis didaftarkan.";
                    continue;
                }
            } else {
                // Jika siswa sudah ada dan kolom kelas di Excel terisi, update kelas jika belum ada
                if (! empty($studentClass)) {
                    User::where('id', $studentsByNis[$nis])
                        ->where(function ($q) {
                            $q->whereNull('class_name')->orWhere('class_name', '');
                        })
                        ->update(['class_name' => $studentClass]);
                }
            }

            if (empty($title)) {
                $errorLogs[] = "Baris $rowNumber: Judul catatan tidak boleh kosong.";
                continue;
            }

            if ($points <= 0) {
                $errorLogs[] = "Baris $rowNumber: Poin harus berupa angka lebih besar dari 0 (Ditemukan: '{$row[$colPoints]}').";
                continue;
            }

            // Parse tanggal (bisa format Y-m-d, d/m/Y, atau kosong -> hari ini)
            $formattedDate = now()->toDateString();
            if (! empty($rawDate)) {
                try {
                    $formattedDate = Carbon::parse($rawDate)->toDateString();
                } catch (\Throwable $e) {
                    $formattedDate = now()->toDateString();
                }
            }

            // Simpan ke database
            StudentPoint::create([
                'student_id' => $studentsByNis[$nis],
                'teacher_id' => $teacherId,
                'type' => $type,
                'title' => $title,
                'points' => $points,
                'date' => $formattedDate,
                'description' => $description,
            ]);

            $successCount++;
        }

        $message = "Berhasil mengimpor $successCount data poin $type dari file Excel.";

        if (! empty($errorLogs)) {
            return redirect()->route('guru.points.index', ['type' => $type])
                ->with('success', $message)
                ->with('import_errors', $errorLogs);
        }

        return redirect()->route('guru.points.index', ['type' => $type])
            ->with('success', $message);
    }

    /**
     * Download template Excel untuk guru.
     */
    public function downloadTemplate(Request $request)
    {
        $type = $request->query('type', 'prestasi');

        if ($type === 'pelanggaran') {
            $rows = [
                ['NIS Siswa', 'Nama Siswa / Santri', 'Kelas', 'Nama Pelanggaran / Catatan Ketertiban', 'Poin Pelanggaran', 'Tanggal (YYYY-MM-DD)', 'Keterangan Tambahan'],
                ['2026001', 'Ahmad Fatih Pratama', '7 SMP IT', 'Terlambat Masuk Jam Pertama', 10, now()->toDateString(), 'Terlambat lebih dari 15 menit'],
                ['2026002', 'Fathimah Azzahra', '8 SMP IT', 'Seragam Tidak Sesuai Aturan Sekolah', 10, now()->toDateString(), 'Tidak memakai atribut lengkap'],
                ['2026005', 'Muhammad Ziyad', '10 SMA IT', 'Tidak Mengikuti Shalat Berjamaah', 15, now()->toDateString(), 'Di kelas saat jam shalat berjamaah'],
            ];
            $filename = 'template_upload_poin_pelanggaran_izzudin.xlsx';
        } else {
            $rows = [
                ['NIS Siswa', 'Nama Siswa / Santri', 'Kelas', 'Nama Prestasi / Capaian Kegiatan', 'Poin Prestasi', 'Tanggal (YYYY-MM-DD)', 'Keterangan Tambahan'],
                ['2026001', 'Ahmad Fatih Pratama', '7 SMP IT', 'Juara 1 Lomba MTQ Tingkat Kota', 50, now()->toDateString(), 'Perwakilan SIT Izzuddin Palembang'],
                ['2026002', 'Fathimah Azzahra', '8 SMP IT', 'Hafalan Al-Quran Juz 30 Mutqin', 50, now()->toDateString(), 'Ujian tasmi sekali duduk nilai A'],
                ['2026003', 'Ali Zainal Abidin', '9 SMP IT', 'Juara 2 Olimpiade Sains Tingkat Provinsi', 40, now()->toDateString(), 'Bidang Matematika Terpadu'],
                ['2026004', 'Maryam Shalihah', '1 SD IT', 'Disiplin Shalat Berjamaah & Akhlak Teladan', 25, now()->toDateString(), 'Penghargaan santri teladan bulanan'],
            ];
            $filename = 'template_upload_poin_prestasi_izzudin.xlsx';
        }

        $this->excelService->downloadXlsx($rows, $filename);
    }
}
