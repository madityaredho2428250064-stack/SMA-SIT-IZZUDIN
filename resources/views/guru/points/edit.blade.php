@extends('layouts.app')

@section('title', 'Edit Catatan Poin')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <!-- Tombol Kembali -->
    <div>
        <a href="{{ route('guru.points.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-800 transition">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Poin
        </a>
    </div>

    <!-- Card Form -->
    <div class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200/80 shadow-sm">
        
        <div class="flex items-center gap-3 border-b border-slate-100 pb-4 mb-6">
            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-800 flex items-center justify-center text-xl font-bold">
                <i class="fa-regular fa-pen-to-square"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-800">Edit Catatan Poin Siswa</h1>
                <p class="text-xs text-slate-500">Perbarui data catatan prestasi atau pelanggaran siswa.</p>
            </div>
        </div>

        <form action="{{ route('guru.points.update', $point->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Jenis Poin: Prestasi atau Pelanggaran -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Jenis Catatan <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer border-2 rounded-xl p-3 flex items-center gap-2.5 transition">
                        <input type="radio" name="type" value="prestasi" {{ old('type', $point->type) === 'prestasi' ? 'checked' : '' }} class="text-emerald-600 focus:ring-emerald-500">
                        <span class="text-xs font-bold text-emerald-900"><i class="fa-solid fa-trophy mr-1 text-amber-500"></i> Poin Prestasi (+)</span>
                    </label>
                    <label class="cursor-pointer border-2 rounded-xl p-3 flex items-center gap-2.5 transition">
                        <input type="radio" name="type" value="pelanggaran" {{ old('type', $point->type) === 'pelanggaran' ? 'checked' : '' }} class="text-rose-600 focus:ring-rose-500">
                        <span class="text-xs font-bold text-rose-900"><i class="fa-solid fa-shield-halved mr-1 text-rose-500"></i> Catatan Pelanggaran</span>
                    </label>
                </div>
            </div>

            <!-- Pilih Siswa -->
            <div>
                <label for="student_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Siswa <span class="text-red-500">*</span>
                </label>
                <select name="student_id" id="student_id" required class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    @foreach($students as $st)
                        <option value="{{ $st->id }}" {{ old('student_id', $point->student_id) == $st->id ? 'selected' : '' }}>
                            {{ $st->name }} (NIS: {{ $st->nis }}) - {{ $st->class_name }}
                        </option>
                    @endforeach
                </select>
                @error('student_id')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Judul Catatan -->
            <div>
                <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Judul Prestasi / Pelanggaran <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="title" 
                    id="title" 
                    value="{{ old('title', $point->title) }}" 
                    required 
                    class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border @error('title') border-red-500 @else border-slate-300 @enderror rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                >
                @error('title')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Grid 2 Kolom: Jumlah Poin & Tanggal -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                
                <div>
                    <label for="points" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Bobot Poin (Angka) <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="number" 
                        name="points" 
                        id="points" 
                        value="{{ old('points', $point->points) }}" 
                        min="1" 
                        required 
                        class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                    >
                    @error('points')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="date" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Tanggal Kejadian <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="date" 
                        name="date" 
                        id="date" 
                        value="{{ old('date', $point->date->format('Y-m-d')) }}" 
                        required 
                        class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                    >
                    @error('date')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Keterangan Tambahan -->
            <div>
                <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Keterangan Tambahan (Opsional)
                </label>
                <textarea 
                    name="description" 
                    id="description" 
                    rows="3" 
                    class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                >{{ old('description', $point->description) }}</textarea>
            </div>

            <!-- Tombol Submit -->
            <div class="pt-3 flex items-center justify-end gap-3">
                <a href="{{ route('guru.points.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-md transition flex items-center gap-2">
                    <i class="fa-solid fa-check"></i> Perbarui Data
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
