@extends('layouts.app')

@section('title', 'Master Kategori Prestasi & Pelanggaran')

@section('content')
<div class="space-y-6">

    <!-- Header & Button Tambah -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl md:text-2xl font-black text-slate-800">Master Kategori Poin</h1>
            <p class="text-xs text-slate-500 mt-0.5">Daftar acuan standar poin prestasi dan pelanggaran Yayasan Izzudin.</p>
        </div>

        <button 
            type="button" 
            onclick="openAddCategoryModal()" 
            class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-md transition flex items-center gap-2"
        >
            <i class="fa-solid fa-plus"></i> + Tambah Kategori Baru
        </button>
    </div>

    <!-- Tabel Kategori -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-3.5 pl-5">Tipe</th>
                        <th class="p-3.5">Nama Kategori / Kegiatan</th>
                        <th class="p-3.5">Standar Poin</th>
                        <th class="p-3.5">Deskripsi</th>
                        <th class="p-3.5">Jumlah Digunakan</th>
                        <th class="p-3.5 pr-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($categories as $cat)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-3.5 pl-5 whitespace-nowrap">
                                @if($cat->type === 'prestasi')
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-[10px] uppercase">
                                        <i class="fa-solid fa-trophy mr-1 text-amber-500"></i> Prestasi
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 font-extrabold text-[10px] uppercase">
                                        <i class="fa-solid fa-triangle-exclamation mr-1"></i> Pelanggaran
                                    </span>
                                @endif
                            </td>
                            <td class="p-3.5 font-bold text-slate-800">
                                {{ $cat->name }}
                            </td>
                            <td class="p-3.5 whitespace-nowrap font-black text-sm {{ $cat->type === 'prestasi' ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $cat->type === 'prestasi' ? '+' : '' }}{{ $cat->default_points }} Poin
                            </td>
                            <td class="p-3.5 text-slate-500 max-w-sm">
                                {{ $cat->description ?: '-' }}
                            </td>
                            <td class="p-3.5 whitespace-nowrap">
                                <span class="bg-slate-100 px-2 py-0.5 rounded text-slate-600 font-bold">
                                    {{ $cat->student_points_count ?? 0 }} kali
                                </span>
                            </td>
                            <td class="p-3.5 pr-5 text-right whitespace-nowrap">
                                <button 
                                    type="button" 
                                    onclick='openEditCategoryModal(@json($cat))' 
                                    class="text-blue-600 hover:text-blue-800 font-bold mr-3"
                                >
                                    <i class="fa-regular fa-pen-to-square"></i> Edit
                                </button>
                                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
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
                            <td colspan="6" class="p-8 text-center text-slate-400">
                                Belum ada kategori standar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL TAMBAH KATEGORI -->
<div id="addCategoryModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="font-bold text-base text-slate-800">Tambah Kategori Baru</h3>
            <button type="button" onclick="closeAddCategoryModal()" class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tipe Kategori *</label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="border rounded-xl p-2.5 flex items-center gap-2 cursor-pointer text-xs font-bold text-emerald-800 bg-emerald-50">
                        <input type="radio" name="type" value="prestasi" checked class="text-emerald-600">
                        <span>Prestasi (+)</span>
                    </label>
                    <label class="border rounded-xl p-2.5 flex items-center gap-2 cursor-pointer text-xs font-bold text-rose-800 bg-rose-50">
                        <input type="radio" name="type" value="pelanggaran" class="text-rose-600">
                        <span>Pelanggaran (-)</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Kategori / Catatan *</label>
                <input type="text" name="name" required placeholder="Contoh: Lulus Tasmi' 1 Juz / Terlambat Masuk" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Standar Bobot Poin *</label>
                <input type="number" name="default_points" value="10" min="1" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi / Ketentuan</label>
                <textarea name="description" rows="2" placeholder="Ketentuan atau kriteria perolehan poin..." class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>

            <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeAddCategoryModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-sm">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT KATEGORI -->
<div id="editCategoryModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="font-bold text-base text-slate-800">Edit Kategori</h3>
            <button type="button" onclick="closeEditCategoryModal()" class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>

        <form id="editCategoryForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tipe Kategori *</label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="border rounded-xl p-2.5 flex items-center gap-2 cursor-pointer text-xs font-bold text-emerald-800 bg-emerald-50">
                        <input type="radio" name="type" id="edit_cat_prestasi" value="prestasi" class="text-emerald-600">
                        <span>Prestasi (+)</span>
                    </label>
                    <label class="border rounded-xl p-2.5 flex items-center gap-2 cursor-pointer text-xs font-bold text-rose-800 bg-rose-50">
                        <input type="radio" name="type" id="edit_cat_pelanggaran" value="pelanggaran" class="text-rose-600">
                        <span>Pelanggaran (-)</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Kategori / Catatan *</label>
                <input type="text" name="name" id="edit_cat_name" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Standar Bobot Poin *</label>
                <input type="number" name="default_points" id="edit_cat_points" min="1" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi / Ketentuan</label>
                <textarea name="description" id="edit_cat_desc" rows="2" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>

            <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeEditCategoryModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm">Perbarui Kategori</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openAddCategoryModal() {
        document.getElementById('addCategoryModal').classList.remove('hidden');
    }
    function closeAddCategoryModal() {
        document.getElementById('addCategoryModal').classList.add('hidden');
    }

    function openEditCategoryModal(cat) {
        document.getElementById('editCategoryForm').action = `/admin/categories/${cat.id}`;
        document.getElementById('edit_cat_name').value = cat.name;
        document.getElementById('edit_cat_points').value = cat.default_points;
        document.getElementById('edit_cat_desc').value = cat.description || '';
        if (cat.type === 'prestasi') {
            document.getElementById('edit_cat_prestasi').checked = true;
        } else {
            document.getElementById('edit_cat_pelanggaran').checked = true;
        }
        document.getElementById('editCategoryModal').classList.remove('hidden');
    }
    function closeEditCategoryModal() {
        document.getElementById('editCategoryModal').classList.add('hidden');
    }
</script>
@endpush
