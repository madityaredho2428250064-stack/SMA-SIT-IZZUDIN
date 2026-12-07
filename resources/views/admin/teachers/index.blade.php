@extends('layouts.app')

@section('title', 'Manajemen Data Guru')

@section('content')
<div class="space-y-6">

    <!-- Header & Button Tambah -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl md:text-2xl font-black text-slate-800">Manajemen Dewan Guru</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola akun pendidik dan pembina ketertiban Yayasan Izzuddin.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.teachers.credentials') }}"
               class="px-3.5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs shadow-sm transition flex items-center gap-2">
                <i class="fa-solid fa-key"></i> Kredensial Guru (.xlsx)
            </a>
            <button 
                type="button" 
                onclick="openImportTeacherModal()" 
                class="px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-emerald-950 font-extrabold text-xs shadow-sm transition flex items-center gap-2 cursor-pointer"
            >
                <i class="fa-solid fa-file-excel"></i> Upload Excel Guru
            </button>
            <button 
                type="button" 
                onclick="openAddTeacherModal()" 
                class="px-4 py-2.5 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white font-bold text-xs shadow-md transition flex items-center gap-2 cursor-pointer"
            >
                <i class="fa-solid fa-user-plus"></i> + Tambah Guru Baru
            </button>
        </div>
    </div>

    <!-- Tabel Guru -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-3.5 pl-5">Nama Guru</th>
                        <th class="p-3.5">Username Login</th>
                        <th class="p-3.5">NIP</th>
                        <th class="p-3.5">Email</th>
                        <th class="p-3.5">No. HP</th>
                        <th class="p-3.5">Total Input Poin</th>
                        <th class="p-3.5 pr-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($teachers as $tg)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-3.5 pl-5 font-bold text-slate-800">
                                {{ $tg->name }}
                            </td>
                            <td class="p-3.5 font-mono text-indigo-700 font-bold">
                                {{ $tg->username }}
                            </td>
                            <td class="p-3.5 text-slate-500 font-mono">
                                {{ $tg->nip ?: '-' }}
                            </td>
                            <td class="p-3.5 text-slate-500">
                                {{ $tg->email ?: '-' }}
                            </td>
                            <td class="p-3.5 text-slate-500">
                                {{ $tg->phone ?: '-' }}
                            </td>
                            <td class="p-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 font-bold text-[11px]">
                                    {{ $tg->awarded_points_count ?? 0 }} Catatan
                                </span>
                            </td>
                            <td class="p-3.5 pr-5 text-right whitespace-nowrap">
                                <button 
                                    type="button" 
                                    onclick='openEditTeacherModal(@json($tg))' 
                                    class="text-blue-600 hover:text-blue-800 font-bold mr-3"
                                >
                                    <i class="fa-regular fa-pen-to-square"></i> Edit
                                </button>
                                <form action="{{ route('admin.teachers.destroy', $tg->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus guru ini?')">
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
                                Belum ada data guru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($teachers->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50">
                {{ $teachers->links() }}
            </div>
        @endif
    </div>

</div>

<!-- MODAL TAMBAH GURU -->
<div id="addTeacherModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="font-bold text-base text-slate-800">Tambah Guru Baru</h3>
            <button type="button" onclick="closeAddTeacherModal()" class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>

        <form action="{{ route('admin.teachers.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap & Gelar *</label>
                <input type="text" name="name" required placeholder="Contoh: Ust. Fauzi, S.Pd" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Username Login *</label>
                    <input type="text" name="username" required placeholder="Contoh: guru_ahmad" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">NIP (Opsional)</label>
                    <input type="text" name="nip" placeholder="1980..." class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email</label>
                    <input type="email" name="email" placeholder="guru@izzudin.sch.id" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">No. HP / WhatsApp</label>
                    <input type="text" name="phone" placeholder="08..." class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Password Login *</label>
                <input type="password" name="password" required placeholder="Masukkan password untuk guru" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeAddTeacherModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white text-xs font-bold shadow-sm">Simpan Guru</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT GURU -->
<div id="editTeacherModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="font-bold text-base text-slate-800">Edit Data Guru</h3>
            <button type="button" onclick="closeEditTeacherModal()" class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>

        <form id="editTeacherForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap & Gelar *</label>
                <input type="text" name="name" id="edit_t_name" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Username Login *</label>
                    <input type="text" name="username" id="edit_t_username" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">NIP (Opsional)</label>
                    <input type="text" name="nip" id="edit_t_nip" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email</label>
                    <input type="email" name="email" id="edit_t_email" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">No. HP / WhatsApp</label>
                    <input type="text" name="phone" id="edit_t_phone" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Reset Password (Opsional)</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeEditTeacherModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm">Perbarui Data Guru</button>
            </div>
        </form>
    </div>
</div>
<!-- MODAL IMPORT EXCEL GURU -->
<div id="importTeacherModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-file-excel"></i>
                </div>
                <div>
                    <h3 class="font-bold text-base text-slate-800">Upload Excel Akun Guru</h3>
                    <p class="text-[11px] text-slate-400">Buat banyak akun guru sekaligus melalui file Excel (.xlsx / .csv).</p>
                </div>
            </div>
            <button type="button" onclick="closeImportTeacherModal()" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <form action="{{ route('admin.teachers.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Pilih File Excel (.xlsx / .csv) *</label>
                <input type="file" name="excel_file" accept=".xlsx,.csv,.txt" required class="w-full text-xs text-slate-600 border-2 border-dashed border-slate-300 rounded-xl p-4 bg-slate-50 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-700 file:text-white hover:file:bg-indigo-800 cursor-pointer">
            </div>

            <div class="p-3.5 rounded-xl bg-indigo-50 border border-indigo-200 text-[11px] text-indigo-950 space-y-1.5">
                <div class="flex items-center justify-between">
                    <span class="font-bold"><i class="fa-solid fa-circle-info text-indigo-700 mr-1"></i> Format Kolom Excel Guru:</span>
                    <a href="{{ route('admin.teachers.template') }}" class="font-bold text-indigo-700 underline">Download Template (.xlsx)</a>
                </div>
                <p class="text-slate-600">
                    <strong>Kolom:</strong> Nama Lengkap &amp; Gelar | Username Login <em>(opsional, otomatis dibuat jika kosong)</em> | NIP <em>(opsional)</em> | Email <em>(opsional)</em> | No. HP <em>(opsional)</em> | Password <em>(kosong = password)</em>
                </p>
            </div>

            <div class="pt-2 flex justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeImportTeacherModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white text-xs font-bold shadow-sm flex items-center gap-1.5">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Impor Akun Guru
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openImportTeacherModal() {
        document.getElementById('importTeacherModal').classList.remove('hidden');
    }
    function closeImportTeacherModal() {
        document.getElementById('importTeacherModal').classList.add('hidden');
    }

    function openAddTeacherModal() {
        document.getElementById('addTeacherModal').classList.remove('hidden');
    }
    function closeAddTeacherModal() {
        document.getElementById('addTeacherModal').classList.add('hidden');
    }

    function openEditTeacherModal(teacher) {
        document.getElementById('editTeacherForm').action = `/admin/teachers/${teacher.id}`;
        document.getElementById('edit_t_name').value = teacher.name;
        document.getElementById('edit_t_username').value = teacher.username;
        document.getElementById('edit_t_nip').value = teacher.nip || '';
        document.getElementById('edit_t_email').value = teacher.email || '';
        document.getElementById('edit_t_phone').value = teacher.phone || '';
        document.getElementById('editTeacherModal').classList.remove('hidden');
    }
    function closeEditTeacherModal() {
        document.getElementById('editTeacherModal').classList.add('hidden');
    }
</script>
@endpush
