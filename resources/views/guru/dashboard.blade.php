@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
<div class="space-y-6">

    {{-- Islamic Basmalah & Hadits Bar --}}
    <div class="rounded-xl px-4 py-2.5 text-center text-white text-xs font-semibold flex flex-wrap items-center justify-between gap-2 shadow-sm"
         style="background: linear-gradient(90deg, #052e16 0%, #14532d 100%);">
        <span class="font-arabic text-base sm:text-lg text-gold-300">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</span>
        <span class="font-arabic text-sm text-green-100 hidden sm:inline">« خَيْرُكُمْ مَنْ تَعَلَّمَ الْقُرْآنَ وَعَلَّمَهُ »</span>
        <span class="bg-forest-800 text-gold-300 px-2.5 py-0.5 rounded text-[10px] font-bold border border-forest-700">
            Yayasan Ma'had Izzuddin · TK · SD · SMP · SMA · Tahfidz
        </span>
    </div>

    {{-- ════════════════════════════════════════
         HERO HEADER — Guru
    ════════════════════════════════════════ --}}
    <div class="relative overflow-hidden rounded-2xl shadow-lg"
         style="background: linear-gradient(135deg, #14532d 0%, #15803d 50%, #166534 100%);">
        <!-- decorative polygon -->
        <div class="absolute inset-0 opacity-10 pointer-events-none" aria-hidden="true">
            <svg viewBox="0 0 200 200" class="absolute -right-10 -top-10 w-72 h-72 text-white" fill="currentColor">
                <polygon points="100,4 122,76 194,76 136,118 158,190 100,148 42,190 64,118 6,76 78,76"/>
            </svg>
        </div>

        <div class="relative z-10 p-6 md:p-8 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-gold-300 text-xs font-bold uppercase tracking-wide mb-3 border border-white/15">
                    <i class="fa-solid fa-chalkboard-user"></i> Portal Asatidz &amp; Guru · SIT Izzuddin Palembang
                </div>
                <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">
                    Ahlan wa Sahlan, {{ Auth::user()->name }}
                </h1>
                <p class="text-sm text-green-200 mt-1.5">
                    NIP: {{ Auth::user()->nip ?: '-' }} &nbsp;·&nbsp; Pencatatan Capaian Prestasi &amp; Ketertiban Santri
                </p>
            </div>

            <!-- Action buttons: Fokus Utama Upload File Excel -->
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('guru.upload.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-gold-400 hover:bg-gold-300 text-forest-950 font-black text-sm shadow-md transition-all hover:scale-105">
                    <i class="fa-solid fa-file-excel text-base"></i> Upload File Excel
                </a>
                <a href="{{ route('guru.points.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-white/15 hover:bg-white/25 text-white font-semibold text-sm border border-white/20 transition-all">
                    <i class="fa-solid fa-clipboard-list text-sm"></i> Lihat &amp; Kelola Data Poin
                </a>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════
         4 STAT CARDS
    ════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

        <div class="stat-card bg-white rounded-2xl border border-slate-200 shadow-card p-5">
            <div class="flex items-start justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-teal-500">
                    <i class="fa-solid fa-pen-to-square text-base"></i>
                </div>
                <span class="text-[10px] font-bold text-teal-500 uppercase tracking-wider bg-teal-50 px-2 py-0.5 rounded-full border border-teal-100">Input</span>
            </div>
            <div class="text-3xl font-black text-slate-800">{{ $stats['my_inputs_count'] }}</div>
            <p class="text-[11px] text-slate-400 mt-1 font-medium">Total data diinput Anda</p>
        </div>

        <div class="stat-card bg-white rounded-2xl border border-slate-200 shadow-card p-5">
            <div class="flex items-start justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-500">
                    <i class="fa-solid fa-award text-base"></i>
                </div>
                <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-100">Prestasi</span>
            </div>
            <div class="text-3xl font-black text-emerald-600">{{ $stats['total_prestasi_added'] }}</div>
            <p class="text-[11px] text-slate-400 mt-1 font-medium">Catatan prestasi santri</p>
        </div>

        <div class="stat-card bg-white rounded-2xl border border-slate-200 shadow-card p-5">
            <div class="flex items-start justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-500">
                    <i class="fa-solid fa-shield-halved text-base"></i>
                </div>
                <span class="text-[10px] font-bold text-rose-500 uppercase tracking-wider bg-rose-50 px-2 py-0.5 rounded-full border border-rose-100">Pelanggaran</span>
            </div>
            <div class="text-3xl font-black text-rose-600">{{ $stats['total_pelanggaran_added'] }}</div>
            <p class="text-[11px] text-slate-400 mt-1 font-medium">Catatan ketertiban santri</p>
        </div>

        <div class="stat-card bg-white rounded-2xl border border-slate-200 shadow-card p-5">
            <div class="flex items-start justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-500">
                    <i class="fa-solid fa-users text-base"></i>
                </div>
                <span class="text-[10px] font-bold text-blue-500 uppercase tracking-wider bg-blue-50 px-2 py-0.5 rounded-full border border-blue-100">Siswa</span>
            </div>
            <div class="text-3xl font-black text-slate-800">{{ $stats['total_students'] }}</div>
            <p class="text-[11px] text-slate-400 mt-1 font-medium">Siswa terdaftar di yayasan</p>
        </div>

    </div>

    {{-- ════════════════════════════════════════
         AKSES KELAS & UPLOAD EXCEL PER KELAS
    ════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-card p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-base">
                    <i class="fa-solid fa-school"></i>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-800">Daftar Kelas (Dari Data Admin)</h2>
                    <p class="text-[11px] text-slate-400">Pilih kelas untuk mengunduh template Excel (sudah terisi nama siswa) lalu unggah poin Prestasi &amp; Pelanggaran.</p>
                </div>
            </div>
            <a href="{{ route('guru.upload.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition-all shadow-sm self-start sm:self-auto">
                <i class="fa-solid fa-cloud-arrow-up"></i> Upload Excel Poin
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            @forelse($schoolClasses as $sc)
                <div class="border border-slate-200 hover:border-emerald-500 rounded-xl p-4 bg-slate-50/50 hover:bg-emerald-50/20 transition flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="text-sm font-black text-emerald-950">{{ $sc->name }}</h3>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold shrink-0">
                                {{ $sc->students_count }} Siswa
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1 line-clamp-1" title="{{ $sc->homeroom_teacher }}">
                            <i class="fa-solid fa-user-tie text-[10px] text-slate-400 mr-1"></i>
                            {{ $sc->homeroom_teacher ?: 'Wali kelas belum diisi' }}
                        </p>
                    </div>
                    <div class="pt-2.5 border-t border-slate-200/70 flex flex-wrap items-center gap-1.5">
                        <a href="{{ route('guru.template.download', ['class' => $sc->name]) }}"
                           class="flex-1 py-1.5 px-2.5 rounded-lg bg-white hover:bg-amber-50 border border-amber-300 text-amber-900 font-bold text-[11px] text-center transition flex items-center justify-center gap-1"
                           title="Download file Excel berisi daftar siswa kelas {{ $sc->name }}">
                            <i class="fa-solid fa-download text-[10px]"></i> Template
                        </a>
                        <a href="{{ route('guru.upload.index', ['class' => $sc->name]) }}"
                           class="flex-1 py-1.5 px-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-[11px] text-center transition flex items-center justify-center gap-1">
                            <i class="fa-solid fa-file-excel text-[10px]"></i> Upload Poin
                        </a>
                        <a href="{{ route('guru.points.index', ['class' => $sc->name]) }}"
                           class="py-1.5 px-2.5 rounded-lg bg-slate-200/70 hover:bg-slate-800 hover:text-white text-slate-700 font-bold text-[11px] transition flex items-center justify-center"
                           title="Lihat siswa & riwayat poin kelas {{ $sc->name }}">
                            <i class="fa-solid fa-eye text-[10px]"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-xs text-slate-400">
                    Belum ada kelas yang ditambahkan oleh Admin.
                </div>
            @endforelse
        </div>
    </div>

    {{-- ════════════════════════════════════════
         UPLOAD EXCEL BANNER
    ════════════════════════════════════════ --}}
    <div class="rounded-2xl border border-yellow-200 overflow-hidden"
         style="background: linear-gradient(135deg, #fefce8 0%, #fef9c3 100%);">
        <div class="p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-yellow-400 text-green-950 flex items-center justify-center text-2xl shrink-0 shadow-sm">
                    <i class="fa-solid fa-file-excel font-black"></i>
                </div>
                <div>
                    <h3 class="font-bold text-yellow-900 text-sm">Unggah Poin Siswa Sekaligus via File Excel (Prestasi &amp; Pelanggaran)</h3>
                    <p class="text-xs text-yellow-700 mt-0.5">
                        Download template kelas, isi kolom Poin Prestasi atau Poin Pelanggaran sesuai kebutuhan, lalu upload.
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('guru.template.download') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white hover:bg-yellow-50 text-yellow-900 border border-yellow-300 text-xs font-bold transition-all shadow-sm">
                    <i class="fa-solid fa-download"></i> Template Excel
                </a>
                <a href="{{ route('guru.upload.index') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-green-700 hover:bg-green-800 text-white text-xs font-bold transition-all shadow-sm">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Upload Sekarang
                </a>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════
         RIWAYAT INPUT TERAKHIR SAYA
    ════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-card overflow-hidden">

        <!-- Card header -->
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-slate-200 flex items-center justify-center text-slate-500">
                    <i class="fa-solid fa-clock-rotate-left text-sm"></i>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-800">10 Catatan Terakhir yang Anda Input</h2>
                    <p class="text-[11px] text-slate-400">Riwayat aktivitas pencatatan Anda</p>
                </div>
            </div>
            <a href="{{ route('guru.points.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-bold text-green-700 hover:text-green-800 transition-colors">
                Lihat Semua <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="px-5 py-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tipe</th>
                        <th class="px-4 py-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Siswa</th>
                        <th class="px-4 py-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kelas</th>
                        <th class="px-4 py-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Catatan</th>
                        <th class="px-4 py-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Poin</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($myRecentInputs as $point)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-3.5 whitespace-nowrap text-slate-500 font-medium">{{ $point->date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if($point->type === 'prestasi')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase">
                                        <i class="fa-solid fa-star text-[8px]"></i> Prestasi
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-bold uppercase">
                                        <i class="fa-solid fa-xmark text-[8px]"></i> Pelanggaran
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="font-bold text-slate-800">{{ $point->student->name ?? '-' }}</span>
                                <span class="block text-[11px] font-normal text-slate-400">NIS: {{ $point->student->nis ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="bg-slate-100 px-2 py-0.5 rounded-md text-slate-600 font-semibold">{{ $point->student->class_name ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3.5 max-w-[200px] truncate text-slate-700" title="{{ $point->title }}">{{ $point->title }}</td>
                            <td class="px-4 py-3.5 font-black whitespace-nowrap text-base {{ $point->type === 'prestasi' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $point->type === 'prestasi' ? '+' : '' }}{{ $point->points }}
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('guru.points.edit', $point->id) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold text-[11px] transition-all mr-1">
                                    <i class="fa-solid fa-pen text-[9px]"></i> Edit
                                </a>
                                <form action="{{ route('guru.points.destroy', $point->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus catatan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-[11px] transition-all">
                                        <i class="fa-solid fa-trash text-[9px]"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-16 text-center">
                                <i class="fa-solid fa-inbox text-slate-300 text-3xl mb-3 block"></i>
                                <p class="text-slate-400 font-medium text-sm">Belum ada catatan yang Anda input.</p>
                                <p class="text-[12px] text-slate-400 mt-1">Silakan klik "Upload Excel" atau "Input Prestasi / Pelanggaran".</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
