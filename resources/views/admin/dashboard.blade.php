@extends('layouts.app')

@section('title', 'Dashboard Administrator')

@section('content')
<div class="space-y-6">

    {{-- Islamic Basmalah & Slogan Bar --}}
    <div class="rounded-xl px-4 py-2.5 text-center text-white text-xs font-semibold flex flex-wrap items-center justify-between gap-2 shadow-sm"
         style="background: linear-gradient(90deg, #052e16 0%, #14532d 100%);">
        <span class="font-arabic text-base sm:text-lg text-gold-300">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</span>
        <span class="font-arabic text-sm text-green-100 hidden sm:inline">« مَعْهَدُ عِزِّ الدِّيْنِ الإِسْلَامِيّ التَّكَامُلِيّ »</span>
        <span class="bg-forest-800 text-gold-300 px-2.5 py-0.5 rounded text-[10px] font-bold border border-forest-700">
            Yayasan Ma'had Izzuddin · TK · SD · SMP · SMA · Tahfidz
        </span>
    </div>

    {{-- ════════════════════════════════════════
         HERO HEADER — Admin
    ════════════════════════════════════════ --}}
    <div class="relative overflow-hidden rounded-2xl shadow-lg"
         style="background: linear-gradient(135deg, #14532d 0%, #166534 45%, #15803d 100%);">
        <!-- decorative pattern -->
        <div class="absolute inset-0 opacity-10" aria-hidden="true">
            <svg viewBox="0 0 200 200" class="absolute -right-12 -top-12 w-72 h-72 text-white" fill="currentColor">
                <polygon points="100,4 122,76 194,76 136,118 158,190 100,148 42,190 64,118 6,76 78,76"/>
            </svg>
            <svg viewBox="0 0 200 200" class="absolute -left-10 -bottom-10 w-56 h-56 text-white" fill="currentColor">
                <polygon points="100,4 122,76 194,76 136,118 158,190 100,148 42,190 64,118 6,76 78,76"/>
            </svg>
        </div>

        <div class="relative z-10 p-6 md:p-8 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-gold-300 text-xs font-bold uppercase tracking-wide mb-3 border border-white/15">
                    <i class="fa-solid fa-shield-halved text-gold-400"></i>
                    Administrator Pusat · Yayasan Ma'had Izzuddin
                </div>
                <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Panel Kontrol SIT Izzuddin Palembang</h1>
                <p class="text-sm text-green-100 mt-1.5">
                    Kelola data santri, dewan asatidz/guru, serta rekapitulasi poin prestasi &amp; ketertiban berbasis Excel.
                </p>
            </div>

            <!-- Action buttons -->
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <button type="button" onclick="openExportModal()"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-semibold text-sm border border-white/20 transition-all shadow-sm cursor-pointer">
                    <i class="fa-solid fa-file-arrow-down"></i> Unduh Rekap Laporan
                </button>
                <a href="{{ route('admin.students.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-emerald-950 font-extrabold text-sm shadow-md transition-all">
                    <i class="fa-solid fa-school"></i> Kelas &amp; Siswa (Excel)
                </a>
                <a href="{{ route('admin.teachers.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-semibold text-sm border border-white/20 transition-all">
                    <i class="fa-solid fa-chalkboard-user"></i> Kelola Asatidz/Guru
                </a>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════
         4 STAT CARDS
    ════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

        <!-- Siswa -->
        <div class="stat-card bg-white rounded-2xl border border-slate-200 shadow-card p-5">
            <div class="flex items-start justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-500">
                    <i class="fa-solid fa-graduation-cap text-base"></i>
                </div>
                <span class="text-[10px] font-bold text-blue-500 uppercase tracking-wider bg-blue-50 px-2 py-0.5 rounded-full border border-blue-100">Siswa</span>
            </div>
            <div class="text-3xl font-black text-slate-800">{{ $stats['total_students'] }}</div>
            <p class="text-[11px] text-slate-400 mt-1 font-medium">Siswa terdaftar</p>
            <a href="{{ route('admin.students.index') }}"
               class="mt-3 text-[11px] text-blue-600 font-semibold hover:underline flex items-center gap-1">
                Kelola data <i class="fa-solid fa-arrow-right text-[9px]"></i>
            </a>
        </div>

        <!-- Guru -->
        <div class="stat-card bg-white rounded-2xl border border-slate-200 shadow-card p-5">
            <div class="flex items-start justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-500">
                    <i class="fa-solid fa-chalkboard-user text-base"></i>
                </div>
                <span class="text-[10px] font-bold text-indigo-500 uppercase tracking-wider bg-indigo-50 px-2 py-0.5 rounded-full border border-indigo-100">Guru</span>
            </div>
            <div class="text-3xl font-black text-slate-800">{{ $stats['total_teachers'] }}</div>
            <p class="text-[11px] text-slate-400 mt-1 font-medium">Dewan guru aktif</p>
            <a href="{{ route('admin.teachers.index') }}"
               class="mt-3 text-[11px] text-indigo-600 font-semibold hover:underline flex items-center gap-1">
                Kelola data <i class="fa-solid fa-arrow-right text-[9px]"></i>
            </a>
        </div>

        <!-- Poin Prestasi -->
        <div class="stat-card bg-white rounded-2xl border border-slate-200 shadow-card p-5">
            <div class="flex items-start justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-500">
                    <i class="fa-solid fa-trophy text-base"></i>
                </div>
                <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-100">Prestasi</span>
            </div>
            <div class="text-3xl font-black text-emerald-600">+{{ number_format($stats['total_prestasi_points']) }}</div>
            <p class="text-[11px] text-slate-400 mt-1 font-medium">{{ $stats['prestasi_count'] }} kali pencatatan</p>
        </div>

        <!-- Poin Pelanggaran -->
        <div class="stat-card bg-white rounded-2xl border border-slate-200 shadow-card p-5">
            <div class="flex items-start justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-500">
                    <i class="fa-solid fa-shield-halved text-base"></i>
                </div>
                <span class="text-[10px] font-bold text-rose-500 uppercase tracking-wider bg-rose-50 px-2 py-0.5 rounded-full border border-rose-100">Pelanggaran</span>
            </div>
            <div class="text-3xl font-black text-rose-600">{{ number_format($stats['total_pelanggaran_points']) }}</div>
            <p class="text-[11px] text-slate-400 mt-1 font-medium">{{ $stats['pelanggaran_count'] }} kali pencatatan</p>
        </div>

    </div>

    {{-- ════════════════════════════════════════
         REKAP LAPORAN PER KELAS
    ════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-card p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-sm">
                    <i class="fa-solid fa-file-excel"></i>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-800">Unduh Rekapitulasi Laporan Per Kelas</h2>
                    <p class="text-[11px] text-slate-400">Pilih kelas di bawah ini untuk mengunduh rekap poin santri dalam format Excel (.xlsx)</p>
                </div>
            </div>
            <button type="button" onclick="openExportModal()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition shadow-sm cursor-pointer self-start sm:self-auto">
                <i class="fa-solid fa-sliders"></i> Opsi Filter Lengkap
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
            <!-- Card Semua Kelas -->
            <div class="border border-slate-200 hover:border-emerald-500 rounded-xl p-3.5 bg-slate-50/70 hover:bg-emerald-50/30 transition flex flex-col justify-between">
                <div class="flex items-start justify-between gap-2 mb-2">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Seluruh Santri</span>
                        <h3 class="text-sm font-black text-slate-800">Semua Kelas</h3>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                        {{ $stats['total_students'] }} Santri
                    </span>
                </div>
                <div class="pt-2 border-t border-slate-200/60 flex items-center gap-1.5">
                    <a href="{{ route('admin.export', ['class' => 'all', 'format' => 'detail']) }}" class="flex-1 py-1 px-2 rounded-lg bg-white hover:bg-emerald-600 hover:text-white border border-slate-200 text-slate-700 font-bold text-[11px] text-center transition flex items-center justify-center gap-1" title="Unduh riwayat transaksi seluruh poin">
                        <i class="fa-solid fa-list-check text-[10px]"></i> Rekap Poin
                    </a>
                    <a href="{{ route('admin.export', ['class' => 'all', 'format' => 'summary']) }}" class="flex-1 py-1 px-2 rounded-lg bg-white hover:bg-emerald-600 hover:text-white border border-slate-200 text-slate-700 font-bold text-[11px] text-center transition flex items-center justify-center gap-1" title="Unduh ringkasan nilai per santri">
                        <i class="fa-solid fa-users text-[10px]"></i> Ringkasan
                    </a>
                </div>
            </div>

            <!-- Loop Tiap Kelas -->
            @forelse($classSummaries as $cs)
                <div class="border border-slate-200 hover:border-emerald-500 rounded-xl p-3.5 bg-white hover:bg-emerald-50/20 transition flex flex-col justify-between shadow-xs">
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Kelas</span>
                            <h3 class="text-sm font-black text-emerald-950">{{ $cs->class_name }}</h3>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                            {{ $cs->total_students }} Santri
                        </span>
                    </div>
                    <div class="pt-2 border-t border-slate-100 flex items-center gap-1.5">
                        <a href="{{ route('admin.export', ['class' => $cs->class_name, 'format' => 'detail']) }}" class="flex-1 py-1 px-2 rounded-lg bg-emerald-50 hover:bg-emerald-700 hover:text-white text-emerald-800 font-bold text-[11px] text-center transition flex items-center justify-center gap-1" title="Unduh daftar riwayat transaksi poin kelas {{ $cs->class_name }}">
                            <i class="fa-solid fa-file-excel text-[10px]"></i> Rekap Poin
                        </a>
                        <a href="{{ route('admin.export', ['class' => $cs->class_name, 'format' => 'summary']) }}" class="flex-1 py-1 px-2 rounded-lg bg-slate-100 hover:bg-slate-800 hover:text-white text-slate-700 font-bold text-[11px] text-center transition flex items-center justify-center gap-1" title="Unduh ringkasan nilai santri kelas {{ $cs->class_name }}">
                            <i class="fa-solid fa-user-check text-[10px]"></i> Ringkasan
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-6 text-center text-slate-400 text-xs">
                    Belum ada kelas yang terdaftar.
                </div>
            @endforelse
        </div>
    </div>

    {{-- ════════════════════════════════════════
         AKTIVITAS TERBARU
    ════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-card overflow-hidden">

        <!-- Card header -->
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-slate-200 flex items-center justify-center text-slate-500">
                    <i class="fa-solid fa-list-check text-sm"></i>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-800">Aktivitas Penginputan Terbaru</h2>
                    <p class="text-[11px] text-slate-400">Seluruh guru · 20 data terakhir</p>
                </div>
            </div>
            <button type="button" onclick="openExportModal()"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-all shadow-sm cursor-pointer">
                <i class="fa-solid fa-download"></i> Unduh Rekap
            </button>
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
                        <th class="px-5 py-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Guru</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($latestActivities as $act)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-3.5 whitespace-nowrap text-slate-500 font-medium">
                                {{ $act->date->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if($act->type === 'prestasi')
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
                                <span class="font-bold text-slate-800">{{ $act->student->name ?? '-' }}</span>
                                <span class="block text-[11px] font-normal text-slate-400">NIS: {{ $act->student->nis ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="bg-slate-100 px-2 py-0.5 rounded-md text-slate-600 font-semibold">{{ $act->student->class_name ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3.5 max-w-[200px] truncate text-slate-700" title="{{ $act->title }}">
                                {{ $act->title }}
                            </td>
                            <td class="px-4 py-3.5 font-black whitespace-nowrap text-base {{ $act->type === 'prestasi' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $act->type === 'prestasi' ? '+' : '' }}{{ $act->points }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-slate-500 font-medium">
                                {{ $act->teacher->name ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-16 text-center">
                                <i class="fa-solid fa-inbox text-slate-300 text-3xl mb-3 block"></i>
                                <p class="text-slate-400 font-medium text-sm">Belum ada catatan aktivitas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Unduh Rekap Laporan -->
    <div id="exportModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 transform transition-all relative">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-lg">
                        <i class="fa-solid fa-file-excel"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-800 text-base">Unduh Rekapitulasi Excel</h3>
                        <p class="text-slate-400 text-xs">Pilih kelas dan filter laporan yang diinginkan</p>
                    </div>
                </div>
                <button type="button" onclick="closeExportModal()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 flex items-center justify-center transition">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <form action="{{ route('admin.export') }}" method="GET" class="space-y-4">
                <!-- Pilihan Kelas -->
                <div>
                    <label for="export_class" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        <i class="fa-solid fa-school text-emerald-600 mr-1"></i> Pilih Kelas Santri
                    </label>
                    <select name="class" id="export_class" class="w-full text-xs bg-slate-50 border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <option value="all">⭐ Semua Kelas (Seluruh Santri)</option>
                        @foreach($classes as $c)
                            <option value="{{ $c }}">Kelas {{ $c }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Pilihan Format Laporan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        <i class="fa-solid fa-table text-emerald-600 mr-1"></i> Format Laporan
                    </label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="cursor-pointer border-2 border-emerald-500 bg-emerald-50/50 rounded-xl p-3 flex flex-col justify-between transition" id="label-format-detail">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs font-bold text-emerald-950">Detail Transaksi</span>
                                <input type="radio" name="format" value="detail" checked onchange="toggleExportFormat(this.value)" class="text-emerald-600 focus:ring-emerald-500">
                            </div>
                            <span class="text-[11px] text-slate-500">Semua riwayat catatan poin per baris (Tanggal, judul, poin, guru)</span>
                        </label>
                        <label class="cursor-pointer border-2 border-slate-200 rounded-xl p-3 flex flex-col justify-between transition hover:bg-slate-50" id="label-format-summary">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs font-bold text-slate-800">Ringkasan Santri</span>
                                <input type="radio" name="format" value="summary" onchange="toggleExportFormat(this.value)" class="text-emerald-600 focus:ring-emerald-500">
                            </div>
                            <span class="text-[11px] text-slate-500">Akumulasi per santri: total prestasi, pelanggaran &amp; saldo</span>
                        </label>
                    </div>
                </div>

                <!-- Filter Jenis Poin (Khusus Format Detail) -->
                <div id="filter-type-container">
                    <label for="export_type" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        <i class="fa-solid fa-filter text-emerald-600 mr-1"></i> Jenis Poin
                    </label>
                    <select name="type" id="export_type" class="w-full text-xs bg-slate-50 border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <option value="all">Semua Poin (Prestasi &amp; Pelanggaran)</option>
                        <option value="prestasi">Hanya Poin Prestasi</option>
                        <option value="pelanggaran">Hanya Poin Pelanggaran</option>
                    </select>
                </div>

                <div class="pt-2 flex items-center gap-2">
                    <button type="button" onclick="closeExportModal()" class="w-1/3 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-bold text-xs hover:bg-slate-100 transition">
                        Batal
                    </button>
                    <button type="submit" class="w-2/3 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-700 hover:from-emerald-800 hover:to-teal-800 text-white font-extrabold text-xs shadow-md transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-file-arrow-down"></i> Unduh File Excel (.xlsx)
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function openExportModal(defaultClass = 'all') {
        const modal = document.getElementById('exportModal');
        const classSelect = document.getElementById('export_class');
        if (classSelect && defaultClass) {
            classSelect.value = defaultClass;
        }
        if (modal) modal.classList.remove('hidden');
    }

    function closeExportModal() {
        const modal = document.getElementById('exportModal');
        if (modal) modal.classList.add('hidden');
    }

    function toggleExportFormat(format) {
        const typeContainer = document.getElementById('filter-type-container');
        const labelDetail = document.getElementById('label-format-detail');
        const labelSummary = document.getElementById('label-format-summary');

        if (format === 'summary') {
            if (typeContainer) typeContainer.classList.add('hidden');
            if (labelDetail) labelDetail.className = 'cursor-pointer border-2 border-slate-200 rounded-xl p-3 flex flex-col justify-between transition hover:bg-slate-50';
            if (labelSummary) labelSummary.className = 'cursor-pointer border-2 border-emerald-500 bg-emerald-50/50 rounded-xl p-3 flex flex-col justify-between transition';
        } else {
            if (typeContainer) typeContainer.classList.remove('hidden');
            if (labelDetail) labelDetail.className = 'cursor-pointer border-2 border-emerald-500 bg-emerald-50/50 rounded-xl p-3 flex flex-col justify-between transition';
            if (labelSummary) labelSummary.className = 'cursor-pointer border-2 border-slate-200 rounded-xl p-3 flex flex-col justify-between transition hover:bg-slate-50';
        }
    }

    // Tutup modal jika klik di latar belakang
    window.addEventListener('click', function(e) {
        const modal = document.getElementById('exportModal');
        if (e.target === modal) {
            closeExportModal();
        }
    });
</script>
@endpush
