@extends('layouts.app')

@section('title', 'Profil Poin: ' . $student->name)

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">

    <!-- Tombol Kembali -->
    <div>
        <a href="{{ route('display.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-800 transition">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Layar Display Utama
        </a>
    </div>

    <!-- Header Profil Siswa -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex items-center justify-center text-2xl font-black shadow-md">
                {{ strtoupper(substr($student->name, 0, 1)) }}
            </div>
            <div>
                <h1 class="text-xl md:text-2xl font-extrabold text-slate-800">{{ $student->name }}</h1>
                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 mt-1">
                    <span class="bg-slate-100 px-2.5 py-1 rounded-md font-semibold text-slate-700">NIS: {{ $student->nis }}</span>
                    <span>•</span>
                    <span class="bg-emerald-50 text-emerald-800 px-2.5 py-1 rounded-md font-bold">Kelas: {{ $student->class_name ?? '-' }}</span>
                    <span>•</span>
                    <span>Jenis Kelamin: {{ $student->gender === 'P' ? 'Perempuan' : 'Laki-laki' }}</span>
                </div>
            </div>
        </div>

        <!-- Ringkasan Poin -->
        <div class="flex items-center gap-3 w-full md:w-auto">
            <div class="flex-1 md:flex-initial p-3 px-5 rounded-xl bg-emerald-50 border border-emerald-200 text-center">
                <span class="text-[11px] font-bold uppercase text-emerald-700 block">Total Prestasi</span>
                <span class="text-2xl font-black text-emerald-700">+{{ $student->total_prestasi ?? 0 }}</span>
            </div>
            <div class="flex-1 md:flex-initial p-3 px-5 rounded-xl bg-rose-50 border border-rose-200 text-center">
                <span class="text-[11px] font-bold uppercase text-rose-700 block">Total Pelanggaran</span>
                <span class="text-2xl font-black text-rose-700">{{ $student->total_pelanggaran ?? 0 }}</span>
            </div>
        </div>
    </div>

    <!-- Dual Column: Riwayat Prestasi & Riwayat Pelanggaran -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Riwayat Prestasi -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
            <div class="p-4 bg-emerald-700 text-white flex items-center justify-between">
                <div class="flex items-center gap-2 font-bold text-sm">
                    <i class="fa-solid fa-trophy text-amber-300"></i>
                    <span>Riwayat Prestasi & Penghargaan ({{ $prestasiList->count() }})</span>
                </div>
                <span class="text-xs bg-white/20 px-2 py-0.5 rounded-full font-bold">Total: +{{ $student->total_prestasi ?? 0 }}</span>
            </div>

            <div class="p-4 divide-y divide-slate-100 flex-1 overflow-y-auto max-h-[500px]">
                @forelse($prestasiList as $p)
                    <div class="py-3 first:pt-0 last:pb-0">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h4 class="font-bold text-sm text-slate-800">{{ $p->title }}</h4>
                                <p class="text-xs text-slate-500 mt-1">{{ $p->description ?: 'Tidak ada keterangan tambahan.' }}</p>
                                <div class="flex items-center gap-2 text-[11px] text-slate-400 mt-2">
                                    <i class="fa-regular fa-calendar"></i>
                                    <span>{{ $p->date->isoFormat('D MMMM Y') }}</span>
                                    <span>•</span>
                                    <span>Oleh: {{ $p->teacher->name ?? 'Guru' }}</span>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 font-extrabold text-xs shrink-0">
                                +{{ $p->points }} Poin
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400">
                        <i class="fa-solid fa-medal text-3xl mb-2 text-slate-300"></i>
                        <p class="text-xs font-medium">Belum ada riwayat prestasi untuk siswa ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Riwayat Pelanggaran -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
            <div class="p-4 bg-rose-700 text-white flex items-center justify-between">
                <div class="flex items-center gap-2 font-bold text-sm">
                    <i class="fa-solid fa-shield-halved text-white"></i>
                    <span>Catatan Pelanggaran & Ketertiban ({{ $pelanggaranList->count() }})</span>
                </div>
                <span class="text-xs bg-white/20 px-2 py-0.5 rounded-full font-bold">Total: {{ $student->total_pelanggaran ?? 0 }} Poin</span>
            </div>

            <div class="p-4 divide-y divide-slate-100 flex-1 overflow-y-auto max-h-[500px]">
                @forelse($pelanggaranList as $l)
                    <div class="py-3 first:pt-0 last:pb-0">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h4 class="font-bold text-sm text-slate-800">{{ $l->title }}</h4>
                                <p class="text-xs text-slate-500 mt-1">{{ $l->description ?: 'Tidak ada keterangan tambahan.' }}</p>
                                <div class="flex items-center gap-2 text-[11px] text-slate-400 mt-2">
                                    <i class="fa-regular fa-calendar"></i>
                                    <span>{{ $l->date->isoFormat('D MMMM Y') }}</span>
                                    <span>•</span>
                                    <span>Pencatat: {{ $l->teacher->name ?? 'Guru' }}</span>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-rose-100 text-rose-800 font-extrabold text-xs shrink-0">
                                {{ $l->points }} Poin
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400">
                        <i class="fa-solid fa-circle-check text-3xl mb-2 text-emerald-500"></i>
                        <p class="text-xs font-medium text-slate-600">Alhamdulillah! Tidak ada catatan pelanggaran.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
