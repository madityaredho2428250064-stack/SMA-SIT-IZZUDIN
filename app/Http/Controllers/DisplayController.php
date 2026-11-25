<?php

namespace App\Http\Controllers;

use App\Models\StudentPoint;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DisplayController extends Controller
{
    public function index(Request $request): View
    {
        $selectedClass = $request->query('class');
        $search = $request->query('q');

        // Classes list for filter
        $classes = User::where('role', 'siswa')
            ->whereNotNull('class_name')
            ->distinct()
            ->pluck('class_name')
            ->sort()
            ->values();

        // 1. Leaderboard Prestasi (Top Siswa Berprestasi)
        $topPrestasiQuery = User::where('role', 'siswa')
            ->withSum('prestasiPoints as total_prestasi_points', 'points')
            ->withSum('pelanggaranPoints as total_pelanggaran_points', 'points')
            ->when($selectedClass, function ($query, $class) {
                return $query->where('class_name', $class);
            })
            ->when($search, function ($query, $s) {
                return $query->where(function ($q) use ($s) {
                    $q->where('name', 'like', "%{$s}%")
                      ->orWhere('nis', 'like', "%{$s}%");
                });
            })
            ->orderByDesc('total_prestasi_points');

        $topPrestasi = (clone $topPrestasiQuery)->take(10)->get();

        // 2. Monitoring Pelanggaran Siswa (yang memiliki poin pelanggaran > 0)
        $monitoringPelanggaran = User::where('role', 'siswa')
            ->whereHas('pelanggaranPoints')
            ->withSum('pelanggaranPoints as total_pelanggaran_points', 'points')
            ->withSum('prestasiPoints as total_prestasi_points', 'points')
            ->when($selectedClass, function ($query, $class) {
                return $query->where('class_name', $class);
            })
            ->when($search, function ($query, $s) {
                return $query->where(function ($q) use ($s) {
                    $q->where('name', 'like', "%{$s}%")
                      ->orWhere('nis', 'like', "%{$s}%");
                });
            })
            ->orderByDesc('total_pelanggaran_points')
            ->take(10)
            ->get();

        // 3. Catatan Prestasi Terbaru
        $latestPrestasi = StudentPoint::with(['student', 'teacher', 'category'])
            ->where('type', 'prestasi')
            ->latest('date')
            ->latest('id')
            ->take(8)
            ->get();

        // 4. Catatan Pelanggaran Terbaru
        $latestPelanggaran = StudentPoint::with(['student', 'teacher', 'category'])
            ->where('type', 'pelanggaran')
            ->latest('date')
            ->latest('id')
            ->take(8)
            ->get();

        // 5. Statistik Umum
        $stats = [
            'total_siswa' => User::where('role', 'siswa')->count(),
            'total_guru' => User::where('role', 'guru')->count(),
            'total_poin_prestasi' => (int) StudentPoint::where('type', 'prestasi')->sum('points'),
            'total_poin_pelanggaran' => (int) StudentPoint::where('type', 'pelanggaran')->sum('points'),
            'total_prestasi_tercatat' => StudentPoint::where('type', 'prestasi')->count(),
            'total_pelanggaran_tercatat' => StudentPoint::where('type', 'pelanggaran')->count(),
        ];

        return view('display.index', compact(
            'topPrestasi',
            'monitoringPelanggaran',
            'latestPrestasi',
            'latestPelanggaran',
            'stats',
            'classes',
            'selectedClass',
            'search'
        ));
    }

    /**
     * Detail siswa untuk display publik / pencarian cepat.
     */
    public function studentDetail(User $student): View
    {
        abort_if($student->role !== 'siswa', 404);

        $student->loadSum('prestasiPoints as total_prestasi', 'points');
        $student->loadSum('pelanggaranPoints as total_pelanggaran', 'points');

        $prestasiList = $student->prestasiPoints()
            ->with(['teacher', 'category'])
            ->latest('date')
            ->get();

        $pelanggaranList = $student->pelanggaranPoints()
            ->with(['teacher', 'category'])
            ->latest('date')
            ->get();

        return view('display.student', compact('student', 'prestasiList', 'pelanggaranList'));
    }

    /**
     * Live search endpoint for quick search modal.
     */
    public function search(Request $request): JsonResponse
    {
        $q = trim($request->query('q', ''));
        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $students = User::where('role', 'siswa')
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('nis', 'like', "%{$q}%")
                      ->orWhere('class_name', 'like', "%{$q}%");
            })
            ->withSum('prestasiPoints as total_prestasi', 'points')
            ->withSum('pelanggaranPoints as total_pelanggaran', 'points')
            ->take(8)
            ->get(['id', 'name', 'nis', 'class_name']);

        return response()->json($students);
    }
}
