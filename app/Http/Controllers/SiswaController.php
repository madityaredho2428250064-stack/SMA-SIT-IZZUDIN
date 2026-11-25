<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function dashboard(): View
    {
        $student = Auth::user();

        $prestasiPoints = $student->prestasiPoints()
            ->with(['teacher', 'category'])
            ->latest('date')
            ->latest('id')
            ->get();

        $pelanggaranPoints = $student->pelanggaranPoints()
            ->with(['teacher', 'category'])
            ->latest('date')
            ->latest('id')
            ->get();

        $totalPrestasi = (int) $prestasiPoints->sum('points');
        $totalPelanggaran = (int) $pelanggaranPoints->sum('points');

        // Predikat Prestasi
        if ($totalPrestasi >= 150) {
            $badge = ['name' => 'Bintang Emas Utama', 'color' => 'bg-amber-500 text-white', 'icon' => 'fa-crown'];
        } elseif ($totalPrestasi >= 75) {
            $badge = ['name' => 'Bintang Perak', 'color' => 'bg-emerald-600 text-white', 'icon' => 'fa-award'];
        } elseif ($totalPrestasi >= 25) {
            $badge = ['name' => 'Bintang Perunggu', 'color' => 'bg-blue-600 text-white', 'icon' => 'fa-medal'];
        } else {
            $badge = ['name' => 'Siswa Aktif', 'color' => 'bg-slate-600 text-white', 'icon' => 'fa-star'];
        }

        // Status Ketertiban Pelanggaran
        if ($totalPelanggaran === 0) {
            $statusKetertiban = ['status' => 'Sangat Tertib', 'badge_class' => 'bg-emerald-100 text-emerald-800 border-emerald-300', 'desc' => 'Alhamdulillah, tidak ada catatan pelanggaran. Pertahankan!'];
        } elseif ($totalPelanggaran <= 20) {
            $statusKetertiban = ['status' => 'Peringatan Ringan', 'badge_class' => 'bg-yellow-100 text-yellow-800 border-yellow-300', 'desc' => 'Tingkatkan kedisiplinan dan patuhi tata tertib yayasan.'];
        } elseif ($totalPelanggaran <= 40) {
            $statusKetertiban = ['status' => 'Peringatan Sedang', 'badge_class' => 'bg-orange-100 text-orange-800 border-orange-300', 'desc' => 'Perlu pembinaan bersama wali kelas & guru BK.'];
        } else {
            $statusKetertiban = ['status' => 'Peringatan Keras (Panggilan Ortu)', 'badge_class' => 'bg-red-100 text-red-800 border-red-300', 'desc' => 'Perhatian serius: Segera lapor ke ruang bimbingan kesiswaan.'];
        }

        return view('siswa.dashboard', compact(
            'student',
            'prestasiPoints',
            'pelanggaranPoints',
            'totalPrestasi',
            'totalPelanggaran',
            'badge',
            'statusKetertiban'
        ));
    }
}
