@extends('layouts.app')

@section('title', 'Portal Siswa: ' . $student->name)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Islamic Basmalah & Doa Menuntut Ilmu --}}
    <div class="rounded-xl px-4 py-2.5 text-center text-white text-xs font-semibold flex flex-wrap items-center justify-between gap-2 shadow-sm"
         style="background: linear-gradient(90deg, #052e16 0%, #14532d 100%);">
        <span class="font-arabic text-base sm:text-lg text-gold-300">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</span>
        <span class="font-arabic text-sm text-green-100 hidden sm:inline">« مَنْ سَلَكَ طَرِيقًا يَلْتَمِسُ فِيهِ عِلْمًا سَهَّلَ اللَّهُ لَهُ بِهِ طَرِيقًا إِلَى الْجَنَّةِ »</span>
        <span class="bg-forest-800 text-gold-300 px-2.5 py-0.5 rounded text-[10px] font-bold border border-forest-700">
            SIT Izzuddin Palembang
        </span>
    </div>

    {{-- ════════════════════════════════════════
         HERO HEADER — Siswa
    ════════════════════════════════════════ --}}
    <div class="relative overflow-hidden rounded-2xl shadow-lg"
         style="background: linear-gradient(135deg, #14532d 0%, #15803d 55%, #166534 100%);">
        <!-- decorative pattern -->
        <div class="absolute inset-0 opacity-10 pointer-events-none" aria-hidden="true">
            <svg viewBox="0 0 200 200" class="absolute -right-10 -top-10 w-72 h-72 text-white" fill="currentColor">
                <polygon points="100,4 122,76 194,76 136,118 158,190 100,148 42,190 64,118 6,76 78,76"/>
            </svg>
        </div>

        <div class="relative z-10 p-6 md:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <!-- Student info -->
            <div class="flex items-center gap-5">
                <!-- Avatar circle with initial -->
                <div class="w-16 h-16 rounded-2xl bg-white/15 border border-white/25 text-yellow-300 flex items-center justify-center text-3xl font-black shrink-0 shadow-inner">
                    {{ strtoupper(substr($student->name, 0, 1)) }}
                </div>
                <div>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/15 text-gold-300 text-[11px] font-bold uppercase mb-2 border border-white/15">
                        <i class="fa-solid fa-id-card text-[10px]"></i> Portal Santri / Siswa · SIT Izzuddin Palembang
                    </div>
                    <h1 class="text-xl md:text-2xl font-black text-white tracking-tight">{{ $student->name }}</h1>
                    <p class="text-sm text-green-200 mt-0.5">
                        NIS: <span class="font-bold text-white">{{ $student->nis }}</span>
                        &nbsp;·&nbsp;
                        Kelas: <span class="font-bold text-white">{{ $student->class_name }}</span>
                    </p>
                </div>
            </div>

            <!-- Predikat badge -->
            <div class="flex flex-col items-end justify-center bg-white/10 backdrop-blur-sm p-4 rounded-xl border border-white/15 shrink-0">
                <span class="text-[10px] text-green-200 uppercase tracking-wider font-semibold mb-1.5">Predikat Prestasi</span>
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full {{ $badge['color'] }} font-black text-xs shadow-sm border border-white/20">
                    <i class="fa-solid {{ $badge['icon'] }}"></i>
                    <span>{{ $badge['name'] }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════
         2 SCORE CARDS
    ════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <!-- Prestasi card -->
        <div class="stat-card bg-white rounded-2xl border border-slate-200 shadow-card p-6 flex items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">
                    <i class="fa-solid fa-trophy text-yellow-500"></i>
                    <span>Akumulasi Poin Prestasi</span>
                </div>
                <div class="text-5xl font-black text-emerald-600 leading-none">+{{ $totalPrestasi }}</div>
                <p class="text-xs text-slate-500 mt-2">Total capaian penghargaan akademik &amp; keislaman</p>
            </div>
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-star text-yellow-400 text-3xl"></i>
            </div>
        </div>

        <!-- Pelanggaran card -->
        <div class="stat-card bg-white rounded-2xl border border-slate-200 shadow-card p-6 flex items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">
                    <i class="fa-solid fa-shield-halved text-rose-500"></i>
                    <span>Akumulasi Poin Pelanggaran</span>
                </div>
                <div class="text-5xl font-black text-rose-600 leading-none">{{ $totalPelanggaran }}</div>
                <div class="mt-2.5">
                    <span class="text-[11px] font-bold px-3 py-1 rounded-full border {{ $statusKetertiban['badge_class'] }}">
                        Status: {{ $statusKetertiban['status'] }}
                    </span>
                </div>
            </div>
            <div class="w-16 h-16 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-circle-exclamation text-rose-500 text-3xl"></i>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════
         STATUS KETERTIBAN MESSAGE
    ════════════════════════════════════════ --}}
    <div class="rounded-xl border {{ $totalPelanggaran === 0 ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-amber-50 border-amber-200 text-amber-900' }} p-4 flex items-center gap-3">
        <i class="fa-solid {{ $totalPelanggaran === 0 ? 'fa-check-circle text-emerald-500' : 'fa-triangle-exclamation text-amber-500' }} text-xl shrink-0"></i>
        <div class="text-sm">
            <span class="font-bold">Catatan Wali Kelas &amp; Guru BK: </span>
            <span>{{ $statusKetertiban['desc'] }}</span>
        </div>
    </div>

    {{-- ════════════════════════════════════════
         DETAIL RIWAYAT — 2 COLUMN
    ════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        {{-- Riwayat Prestasi --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-card overflow-hidden flex flex-col">
            <!-- Header -->
            <div class="px-5 py-3.5 flex items-center justify-between"
                 style="background: linear-gradient(135deg, #15803d 0%, #166534 100%);">
                <div class="flex items-center gap-2 font-bold text-white text-sm">
                    <i class="fa-solid fa-award text-yellow-300"></i>
                    <span>Daftar Prestasi ({{ $prestasiPoints->count() }})</span>
                </div>
                <span class="text-xs bg-white/20 px-2.5 py-0.5 rounded-full text-white font-black">+{{ $totalPrestasi }} Poin</span>
            </div>

            <div class="p-4 divide-y divide-slate-100 flex-1 overflow-y-auto max-h-[420px]">
                @forelse($prestasiPoints as $p)
                    <div class="py-3.5 first:pt-0 last:pb-0">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-sm text-slate-800 truncate">{{ $p->title }}</h4>
                                <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $p->description ?: 'Tidak ada keterangan tambahan.' }}</p>
                                <div class="flex items-center gap-2 text-[11px] text-slate-400 mt-1.5">
                                    <i class="fa-regular fa-calendar text-[10px]"></i>
                                    <span>{{ $p->date->isoFormat('D MMM Y') }}</span>
                                    <span>·</span>
                                    <span>{{ $p->teacher->name ?? 'Pendidik' }}</span>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-xl bg-emerald-100 text-emerald-800 font-black text-sm shrink-0">
                                +{{ $p->points }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="py-14 text-center">
                        <i class="fa-solid fa-trophy text-4xl mb-3 text-slate-200 block"></i>
                        <p class="text-sm font-semibold text-slate-500">Belum ada catatan prestasi.</p>
                        <p class="text-xs text-slate-400 mt-1">Ayo semangat ikuti lomba &amp; setoran tahfidz!</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Riwayat Pelanggaran --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-card overflow-hidden flex flex-col">
            <!-- Header -->
            <div class="px-5 py-3.5 flex items-center justify-between bg-rose-700">
                <div class="flex items-center gap-2 font-bold text-white text-sm">
                    <i class="fa-solid fa-shield-halved text-rose-200"></i>
                    <span>Catatan Ketertiban ({{ $pelanggaranPoints->count() }})</span>
                </div>
                <span class="text-xs bg-white/20 px-2.5 py-0.5 rounded-full text-white font-black">{{ $totalPelanggaran }} Poin</span>
            </div>

            <div class="p-4 divide-y divide-slate-100 flex-1 overflow-y-auto max-h-[420px]">
                @forelse($pelanggaranPoints as $l)
                    <div class="py-3.5 first:pt-0 last:pb-0">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-sm text-slate-800 truncate">{{ $l->title }}</h4>
                                <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $l->description ?: 'Tidak ada keterangan tambahan.' }}</p>
                                <div class="flex items-center gap-2 text-[11px] text-slate-400 mt-1.5">
                                    <i class="fa-regular fa-calendar text-[10px]"></i>
                                    <span>{{ $l->date->isoFormat('D MMM Y') }}</span>
                                    <span>·</span>
                                    <span>{{ $l->teacher->name ?? 'Pendidik' }}</span>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-xl bg-rose-100 text-rose-800 font-black text-sm shrink-0">
                                {{ $l->points }} Poin
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="py-14 text-center">
                        <i class="fa-solid fa-circle-check text-4xl mb-3 text-emerald-400 block"></i>
                        <p class="text-sm font-bold text-slate-700">Masya Allah, Tidak Ada Pelanggaran!</p>
                        <p class="text-xs text-slate-400 mt-1">Kedisiplinan Anda sangat baik, pertahankan!</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
