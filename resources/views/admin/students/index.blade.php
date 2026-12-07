@extends('layouts.app')

@section('title', 'Manajemen Data Siswa')

@section('content')
<div class="space-y-6">

    <!-- Header & Button Tambah -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl md:text-2xl font-black text-slate-800">Manajemen Kelas &amp; Data Siswa</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola daftar kelas, wali kelas, dan seluruh santri / siswa SIT Izzuddin Palembang.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button 
                type="button" 
                onclick="openImportModal()" 
                class="px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-emerald-950 font-extrabold text-xs shadow-sm transition flex items-center gap-2 cursor-pointer"
            >
                <i class="fa-solid fa-file-excel"></i> Upload Excel Kelas &amp; Siswa
            </button>
            <button 
                type="button" 
                onclick="openClassModal()" 
                class="px-3.5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs shadow-sm transition flex items-center gap-2 cursor-pointer"
            >
                <i class="fa-solid fa-school"></i> + Tambah Kelas
            </button>
            <button 
                type="button" 
                onclick="openAddModal()" 
                class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-md transition flex items-center gap-2 cursor-pointer"
            >
                <i class="fa-solid fa-user-plus"></i> + Tambah Siswa
            </button>
        </div>
    </div>

    <!-- Daftar Kelas Ringkas -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-layer-group text-emerald-600"></i> Daftar Kelas Terdaftar ({{ $schoolClasses->count() }})
            </h2>
            <a href="{{ route('admin.students.template') }}" class="text-xs font-bold text-emerald-700 hover:underline flex items-center gap-1">
                <i class="fa-solid fa-download text-[11px]"></i> Download Contoh Excel Format Kelas &amp; Siswa
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
            @forelse($schoolClasses as $sc)
                <div class="border border-slate-200 rounded-xl p-3 flex items-center justify-between gap-2 bg-slate-50/70 hover:border-emerald-400 transition">
                    <div class="min-w-0">
                        <a href="{{ route('admin.students.index', ['class' => $sc->name]) }}" class="text-xs font-black text-emerald-950 hover:text-emerald-700 hover:underline block truncate">
                            {{ $sc->name }}
                        </a>
                        <p class="text-[11px] text-slate-500 truncate" title="{{ $sc->homeroom_teacher }}">
                            {{ $sc->homeroom_teacher ?: 'Wali kelas belum diisi' }}
                        </p>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">
                            {{ $sc->students_count }} Siswa
                        </span>
                        @if($sc->students_count === 0)
                            <form action="{{ route('admin.classes.destroy', $sc->id) }}" method="POST" onsubmit="return confirm('Hapus kelas {{ $sc->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-6 h-6 rounded-lg text-rose-500 hover:bg-rose-100 flex items-center justify-center text-[11px]" title="Hapus kelas kosong">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-xs text-slate-400 py-3 text-center">
                    Belum ada kelas. Klik "Upload Excel Kelas &amp; Siswa" atau "+ Tambah Kelas".
                </div>
            @endforelse
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-center justify-between gap-3">
        <form action="{{ route('admin.students.index') }}" method="GET" class="flex flex-wrap items-center gap-2 w-full">
            <select name="class" onchange="this.form.submit()" class="px-3 py-1.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                <option value="">Semua Kelas</option>
                @foreach($classes as $c)
                    <option value="{{ $c }}" {{ $class == $c ? 'selected' : '' }}>{{ $c }}</option>
                @endforeach
            </select>

            <div class="relative flex-1 max-w-sm">
                <input 
                    type="text" 
                    name="q" 
                    value="{{ $search }}" 
                    placeholder="Cari nama atau NIS siswa..." 
                    class="w-full pl-8 pr-3 py-1.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                >
                <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-2.5 text-slate-400 text-xs"></i>
            </div>

            <button type="submit" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold transition">
                Cari
            </button>
            @if($search || $class)
                <a href="{{ route('admin.students.index') }}" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-medium transition">
                    Reset
                </a>
            @endif

            <div class="ml-auto flex flex-wrap items-center gap-1.5">
                <a href="{{ route('admin.students.credentials', ['class' => $class ?: 'all']) }}" 
                   class="px-3 py-1.5 bg-amber-400 hover:bg-amber-300 text-emerald-950 rounded-xl text-xs font-extrabold transition flex items-center gap-1.5 shadow-sm"
                   title="Unduh username, NIS & password default siswa dalam format Excel">
                    <i class="fa-solid fa-key"></i> Kredensial Siswa {{ $class ? '(' . $class . ')' : '' }}
                </a>
                <a href="{{ route('admin.export', ['class' => $class ?: 'all', 'format' => 'detail']) }}" 
                   class="px-3 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-sm"
                   title="Unduh riwayat transaksi poin dalam format Excel">
                    <i class="fa-solid fa-file-excel"></i> Rekap Poin {{ $class ? 'Kelas ' . $class : 'Semua' }}
                </a>
                <a href="{{ route('admin.export', ['class' => $class ?: 'all', 'format' => 'summary']) }}" 
                   class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-sm"
                   title="Unduh ringkasan nilai siswa dalam format Excel">
                    <i class="fa-solid fa-users"></i> Ringkasan Santri
                </a>
            </div>
        </form>
    </div>

    <!-- Tabel Siswa -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-3.5 pl-5">Kredensial Login (NIS / Username)</th>
                        <th class="p-3.5">Nama Siswa</th>
                        <th class="p-3.5">Kelas</th>
                        <th class="p-3.5">L/P</th>
                        <th class="p-3.5">Total Prestasi</th>
                        <th class="p-3.5">Total Pelanggaran</th>
                        <th class="p-3.5 pr-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($students as $st)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-3.5 pl-5">
                                <span class="font-mono font-bold text-slate-900 block">{{ $st->nis ?: '-' }}</span>
                                <span class="font-mono text-[11px] text-emerald-700 font-semibold block">{{ $st->username }}</span>
                            </td>
                            <td class="p-3.5 font-bold text-slate-800">
                                <a href="{{ route('display.student', $st->id) }}" class="hover:text-emerald-700">
                                    {{ $st->name }}
                                </a>
                                @if($st->phone)
                                    <span class="block text-[11px] font-normal text-slate-400"><i class="fa-solid fa-phone text-[9px]"></i> {{ $st->phone }}</span>
                                @endif
                            </td>
                            <td class="p-3.5 whitespace-nowrap">
                                <span class="bg-slate-100 px-2 py-0.5 rounded font-semibold text-slate-600">{{ $st->class_name }}</span>
                            </td>
                            <td class="p-3.5 whitespace-nowrap font-bold">
                                {{ $st->gender ?? '-' }}
                            </td>
                            <td class="p-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-[11px]">
                                    +{{ $st->total_prestasi ?? 0 }} Poin
                                </span>
                            </td>
                            <td class="p-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 font-extrabold text-[11px]">
                                    {{ $st->total_pelanggaran ?? 0 }} Poin
                                </span>
                            </td>
                            <td class="p-3.5 pr-5 text-right whitespace-nowrap">
                                <button 
                                    type="button" 
                                    onclick='openEditModal(@json($st))' 
                                    class="text-blue-600 hover:text-blue-800 font-bold mr-3"
                                >
                                    <i class="fa-regular fa-pen-to-square"></i> Edit
                                </button>
                                <form action="{{ route('admin.students.destroy', $st->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini beserta riwayat poinnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-bold">
                                        <i class="fa-regular fa-trash-can"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-400">
                                Belum ada data siswa ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($students->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50">
                {{ $students->links() }}
            </div>
        @endif
    </div>

</div>

<!-- MODAL TAMBAH SISWA -->
<div id="addModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="font-bold text-base text-slate-800">Tambah Data Siswa Baru</h3>
            <button type="button" onclick="closeAddModal()" class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>

        <form action="{{ route('admin.students.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap Siswa *</label>
                <input type="text" name="name" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">NIS (Opsional)</label>
                    <input type="text" name="nis" placeholder="Otomatis jika dikosongkan" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kelas *</label>
                    <input type="text" name="class_name" list="class-list-options" required placeholder="Contoh: X Al Farabi" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jenis Kelamin</label>
                    <select name="gender" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <option value="L">Laki-laki (L)</option>
                        <option value="P">Perempuan (P)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">No. HP / WhatsApp</label>
                    <input type="text" name="phone" placeholder="08..." class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Password Login Siswa</label>
                <input type="password" name="password" placeholder="Kosongkan untuk default: password" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                <span class="text-[10px] text-slate-400">Default password adalah <code class="font-bold text-emerald-700">password</code></span>
            </div>

            <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeAddModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-sm">Simpan Siswa</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT SISWA -->
<div id="editModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="font-bold text-base text-slate-800">Edit Data Siswa</h3>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>

        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap Siswa *</label>
                <input type="text" name="name" id="edit_name" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Username Login *</label>
                    <input type="text" name="username" id="edit_username" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">NIS (Nomor Induk) *</label>
                    <input type="text" name="nis" id="edit_nis" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kelas *</label>
                <input type="text" name="class_name" id="edit_class" list="class-list-options" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jenis Kelamin</label>
                    <select name="gender" id="edit_gender" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <option value="L">Laki-laki (L)</option>
                        <option value="P">Perempuan (P)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">No. HP / WhatsApp</label>
                    <input type="text" name="phone" id="edit_phone" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Reset Password (Opsional)</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm">Perbarui Siswa</button>
            </div>
        </form>
    </div>
</div>
<!-- Datalist Kelas -->
<datalist id="class-list-options">
    @foreach($classes as $c)
        <option value="{{ $c }}"></option>
    @endforeach
</datalist>

<!-- MODAL IMPORT EXCEL KELAS & SISWA -->
<div id="importModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-file-excel"></i>
                </div>
                <div>
                    <h3 class="font-bold text-base text-slate-800">Upload Excel / CSV Kelas &amp; Siswa</h3>
                    <p class="text-[11px] text-slate-400">Otomatis membuat nama kelas, wali kelas, dan seluruh daftar siswanya.</p>
                </div>
            </div>
            <button type="button" onclick="closeImportModal()" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <form action="{{ route('admin.students.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">File Excel / CSV (.xlsx / .csv) *</label>
                <input type="file" name="excel_file" accept=".xlsx,.csv,.txt" required class="w-full text-xs text-slate-600 border-2 border-dashed border-slate-300 rounded-xl p-4 bg-slate-50 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-700 file:text-white hover:file:bg-emerald-800 cursor-pointer">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Kelas Default (Opsional)</label>
                <input type="text" name="default_class_name" placeholder="Kosongkan jika nama kelas sudah tertulis di dalam Excel" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                <span class="text-[10px] text-slate-400">Hanya dipakai jika file Excel Anda tidak mencantumkan baris judul kelas.</span>
            </div>

            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-[11px] text-emerald-950 space-y-1.5">
                <div class="flex items-center justify-between">
                    <span class="font-bold"><i class="fa-solid fa-circle-info text-emerald-700 mr-1"></i> Format yang Didukung:</span>
                    <a href="{{ route('admin.students.template') }}" class="font-bold text-emerald-700 underline">Download Contoh (.xlsx)</a>
                </div>
                <pre class="bg-white/90 border border-emerald-200 rounded-lg p-2 font-mono text-[10px] overflow-x-auto text-slate-700">NO,NAMA LENGKAP
,
"X Al Farabi (Nama Wali Kelas)",
1,Abdurrahman Azzaki
2,Farhan Ilyas</pre>
            </div>

            <div class="pt-2 flex justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeImportModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-sm flex items-center gap-1.5">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Impor Kelas &amp; Siswa
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH KELAS -->
<div id="classModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="font-bold text-base text-slate-800">Tambah Kelas Baru</h3>
            <button type="button" onclick="closeClassModal()" class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>

        <form action="{{ route('admin.classes.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Kelas *</label>
                <input type="text" name="name" required placeholder="Contoh: X Al Farabi" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Wali Kelas (Opsional)</label>
                <input type="text" name="homeroom_teacher" placeholder="Contoh: Ust. Ahmad - Usth. Siti" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeClassModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-sm">Simpan Kelas</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openImportModal() {
        document.getElementById('importModal').classList.remove('hidden');
    }
    function closeImportModal() {
        document.getElementById('importModal').classList.add('hidden');
    }

    function openClassModal() {
        document.getElementById('classModal').classList.remove('hidden');
    }
    function closeClassModal() {
        document.getElementById('classModal').classList.add('hidden');
    }

    function openAddModal() {
        document.getElementById('addModal').classList.remove('hidden');
    }
    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
    }

    function openEditModal(student) {
        document.getElementById('editForm').action = `/admin/students/${student.id}`;
        document.getElementById('edit_name').value = student.name;
        document.getElementById('edit_username').value = student.username || '';
        document.getElementById('edit_nis').value = student.nis || '';
        document.getElementById('edit_class').value = student.class_name || '';
        document.getElementById('edit_gender').value = student.gender || 'L';
        document.getElementById('edit_phone').value = student.phone || '';
        document.getElementById('editModal').classList.remove('hidden');
    }
    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
@endpush
