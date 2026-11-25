@extends('layouts.app')

@section('title', 'Data Poin Siswa')

@section('content')
<div class="space-y-6">

    <!-- Header & Action Buttons -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl md:text-2xl font-black text-slate-800">Manajemen Data Poin Siswa</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola data poin prestasi dan catatan pelanggaran siswa Yayasan Izzudin.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('guru.upload.index') }}" class="px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-emerald-950 font-bold text-xs shadow-sm transition flex items-center gap-1.5">
                <i class="fa-solid fa-file-excel"></i> Upload Excel
            </a>
            <a href="{{ route('guru.points.create', ['type' => 'prestasi']) }}" class="px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-sm transition flex items-center gap-1.5">
                <i class="fa-solid fa-plus"></i> + Prestasi
            </a>
            <a href="{{ route('guru.points.create', ['type' => 'pelanggaran']) }}" class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-sm transition flex items-center gap-1.5">
                <i class="fa-solid fa-plus"></i> + Pelanggaran
            </a>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-center justify-between gap-3">
        
        <!-- Filter Tabs Tipe -->
        <div class="flex items-center gap-1 w-full md:w-auto">
            <a href="{{ route('guru.points.index', array_merge(request()->query(), ['type' => ''])) }}" 
               class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ !$type ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua
            </a>
            <a href="{{ route('guru.points.index', array_merge(request()->query(), ['type' => 'prestasi'])) }}" 
               class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $type === 'prestasi' ? 'bg-emerald-700 text-white' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
                <i class="fa-solid fa-trophy mr-1"></i> Prestasi Saja
            </a>
            <a href="{{ route('guru.points.index', array_merge(request()->query(), ['type' => 'pelanggaran'])) }}" 
               class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $type === 'pelanggaran' ? 'bg-rose-700 text-white' : 'bg-rose-50 text-rose-800 hover:bg-rose-100' }}">
                <i class="fa-solid fa-shield-halved mr-1"></i> Pelanggaran Saja
            </a>
        </div>

        <!-- Filter Kelas & Search -->
        <form action="{{ route('guru.points.index') }}" method="GET" class="flex flex-wrap items-center gap-2 w-full md:w-auto">
            @if($type)
                <input type="hidden" name="type" value="{{ $type }}">
            @endif

            <select name="class" onchange="this.form.submit()" class="px-3 py-1.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                <option value="">Semua Kelas</option>
                @foreach($classes as $c)
                    <option value="{{ $c }}" {{ $class == $c ? 'selected' : '' }}>{{ $c }}</option>
                @endforeach
            </select>

            <div class="relative flex-1 md:w-56">
                <input 
                    type="text" 
                    name="q" 
                    value="{{ $search }}" 
                    placeholder="Cari siswa/judul..." 
                    class="w-full pl-8 pr-3 py-1.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                >
                <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-2.5 text-slate-400 text-xs"></i>
            </div>

            <button type="submit" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold transition">
                Cari
            </button>
            @if($search || $class || $type)
                <a href="{{ route('guru.points.index') }}" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-medium transition" title="Reset">
                    Reset
                </a>
            @endif
        </form>

    </div>

    <!-- Tabel Data Poin -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-3.5 pl-5">No</th>
                        <th class="p-3.5">Tanggal</th>
                        <th class="p-3.5">Tipe</th>
                        <th class="p-3.5">Siswa</th>
                        <th class="p-3.5">Kelas</th>
                        <th class="p-3.5">Judul Catatan</th>
                        <th class="p-3.5">Poin</th>
                        <th class="p-3.5">Pencatat</th>
                        <th class="p-3.5 pr-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($points as $index => $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-3.5 pl-5 text-slate-400 font-bold">
                                {{ $points->firstItem() + $index }}
                            </td>
                            <td class="p-3.5 whitespace-nowrap text-slate-500">
                                {{ $item->date->format('d/m/Y') }}
                            </td>
                            <td class="p-3.5 whitespace-nowrap">
                                @if($item->type === 'prestasi')
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold uppercase">
                                        <i class="fa-solid fa-star text-[9px] mr-1 text-amber-500"></i> Prestasi
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-extrabold uppercase">
                                        <i class="fa-solid fa-triangle-exclamation text-[9px] mr-1"></i> Pelanggaran
                                    </span>
                                @endif
                            </td>
                            <td class="p-3.5 font-bold text-slate-800">
                                <a href="{{ route('display.student', $item->student_id) }}" class="hover:text-emerald-700 hover:underline">
                                    {{ $item->student->name ?? '-' }}
                                </a>
                                <span class="block text-[11px] font-normal text-slate-400">NIS: {{ $item->student->nis ?? '-' }}</span>
                            </td>
                            <td class="p-3.5 whitespace-nowrap">
                                <span class="bg-slate-100 px-2 py-0.5 rounded font-semibold text-slate-600">{{ $item->student->class_name ?? '-' }}</span>
                            </td>
                            <td class="p-3.5 max-w-xs">
                                <div class="font-bold text-slate-800 truncate" title="{{ $item->title }}">{{ $item->title }}</div>
                                @if($item->description)
                                    <div class="text-[11px] text-slate-400 truncate mt-0.5">{{ $item->description }}</div>
                                @endif
                            </td>
                            <td class="p-3.5 font-black whitespace-nowrap text-sm {{ $item->type === 'prestasi' ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $item->type === 'prestasi' ? '+' : '' }}{{ $item->points }}
                            </td>
                            <td class="p-3.5 whitespace-nowrap text-slate-500 text-[11px]">
                                {{ $item->teacher->name ?? '-' }}
                            </td>
                            <td class="p-3.5 pr-5 text-right whitespace-nowrap">
                                <a href="{{ route('guru.points.edit', $item->id) }}" class="text-blue-600 hover:text-blue-800 font-bold mr-3" title="Edit">
                                    <i class="fa-regular fa-pen-to-square"></i> Edit
                                </a>
                                <form action="{{ route('guru.points.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan poin ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-bold" title="Hapus">
                                        <i class="fa-regular fa-trash-can"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-10 text-center text-slate-400">
                                Tidak ada data poin ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($points->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50">
                {{ $points->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
