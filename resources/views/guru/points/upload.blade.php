@extends('layouts.app')

@section('title', 'Upload Poin via Excel')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Tombol Kembali -->
    <div>
        <a href="{{ route('guru.dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-800 transition">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard Guru
        </a>
    </div>

    <!-- Header Box -->
    <div class="bg-gradient-to-r from-emerald-800 to-teal-800 rounded-2xl p-6 text-white shadow-md">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-xl bg-amber-400 text-emerald-950 flex items-center justify-center text-xl font-bold shadow-sm">
                <i class="fa-solid fa-file-excel"></i>
            </div>
            <div>
                <h1 class="text-xl md:text-2xl font-black">Upload Poin Prestasi & Pelanggaran via Excel</h1>
                <p class="text-xs text-emerald-100">Cukup siapkan file Excel (.xlsx atau .csv), upload, dan sistem akan langsung memasukkan data.</p>
            </div>
        </div>
    </div>

    <!-- Grid: Form Upload & Petunjuk Format -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Form Upload (2 Kolom) -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-5">
            <h2 class="font-bold text-base text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-cloud-arrow-up text-emerald-600"></i> Form Unggah File
            </h2>

            <form action="{{ route('guru.upload.process') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Pilihan Tipe: Prestasi atau Pelanggaran -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Pilih Jenis Poin yang Diupload <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer border-2 border-emerald-500 bg-emerald-50/60 rounded-xl p-3 flex items-center gap-3 transition" id="label-prestasi">
                            <input type="radio" name="type" value="prestasi" checked class="text-emerald-600 focus:ring-emerald-500">
                            <div>
                                <span class="block text-xs font-bold text-emerald-950">Poin Prestasi</span>
                                <span class="text-[11px] text-slate-500">Juara lomba, tahfidz, teladan</span>
                            </div>
                        </label>
                        <label class="cursor-pointer border-2 border-slate-200 rounded-xl p-3 flex items-center gap-3 transition hover:bg-slate-50" id="label-pelanggaran">
                            <input type="radio" name="type" value="pelanggaran" class="text-rose-600 focus:ring-rose-500">
                            <div>
                                <span class="block text-xs font-bold text-slate-800">Poin Pelanggaran</span>
                                <span class="text-[11px] text-slate-500">Terlambat, seragam, kedisiplinan</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Input File Excel with Drag & Drop -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Pilih File Excel (.xlsx / .csv) <span class="text-red-500">*</span>
                    </label>
                    
                    <div 
                        id="dropzone" 
                        class="relative border-2 border-dashed border-slate-300 hover:border-emerald-500 rounded-2xl p-6 text-center bg-slate-50 hover:bg-emerald-50/30 transition-all cursor-pointer group"
                    >
                        <input 
                            type="file" 
                            name="excel_file" 
                            id="excel_file" 
                            accept=".xlsx,.csv" 
                            required 
                            class="hidden"
                        >

                        <!-- State Idle: Belum ada file -->
                        <div id="dropzone-idle" class="space-y-3 pointer-events-none">
                            <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-100/90 text-emerald-700 flex items-center justify-center text-3xl group-hover:scale-110 transition-transform shadow-sm">
                                <i class="fa-solid fa-file-excel"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800 group-hover:text-emerald-800 transition">
                                    Tarik &amp; Lepas (Drag &amp; Drop) file ke sini
                                </p>
                                <p class="text-xs text-slate-500 mt-1">atau <span class="font-bold text-emerald-700 underline">klik untuk mencari file</span> di komputer</p>
                            </div>
                            <p class="text-[11px] text-slate-400">
                                Format didukung: <span class="font-bold text-slate-600">.xlsx</span> atau <span class="font-bold text-slate-600">.csv</span> (Maksimal 5 MB)
                            </p>
                        </div>

                        <!-- State Terpilih: Menampilkan Nama File -->
                        <div id="dropzone-file-info" class="hidden text-left bg-white border border-emerald-300 rounded-xl p-4 shadow-sm">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-lg bg-emerald-700 text-white flex items-center justify-center text-xl shrink-0">
                                        <i class="fa-solid fa-file-excel"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p id="file-name" class="text-xs font-bold text-slate-800 truncate">nama-file.xlsx</p>
                                        <p id="file-size" class="text-[11px] text-slate-400">0 KB</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                                        <i class="fa-solid fa-check"></i> Siap Diimpor
                                    </span>
                                    <button type="button" id="btn-remove-file" class="text-xs text-rose-600 hover:text-rose-800 font-bold px-2 py-1 rounded hover:bg-rose-50 transition" title="Ganti file">
                                        <i class="fa-solid fa-xmark"></i> Ganti
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Feedback Visual saat Drag Over -->
                        <div id="dropzone-overlay" class="hidden absolute inset-0 bg-emerald-700/95 rounded-2xl flex flex-col items-center justify-center text-white backdrop-blur-xs transition pointer-events-none z-10">
                            <i class="fa-solid fa-cloud-arrow-down text-4xl animate-bounce mb-2 text-amber-300"></i>
                            <p class="font-black text-sm">Lepaskan File di Sini</p>
                            <p class="text-xs text-emerald-100">File Excel akan otomatis dipilih</p>
                        </div>
                    </div>

                    <!-- Notifikasi Error Validasi Format Drag Drop -->
                    <p id="drag-error" class="hidden text-xs text-rose-600 mt-2 font-semibold">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i> Format file tidak didukung! Harap masukkan file berekstensi .xlsx atau .csv.
                    </p>

                    @error('excel_file')
                        <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Submit -->
                <div class="pt-2">
                    <button type="submit" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-700 hover:from-emerald-800 hover:to-teal-800 text-white font-extrabold text-sm shadow-md transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <span>Mulai Proses Impor Excel</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Download Template & Panduan (1 Kolom) -->
        <div class="space-y-4">
            
            <!-- Download Template Box -->
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 shadow-sm">
                <h3 class="font-bold text-amber-950 text-sm flex items-center gap-2 mb-2">
                    <i class="fa-solid fa-download text-amber-600"></i> Download Template Excel
                </h3>
                <p class="text-xs text-amber-800 leading-relaxed mb-4">
                    Belum punya formatnya? Unduh template resmi siap pakai yang sudah terisi kolom dan contoh datanya:
                </p>
                <div class="space-y-2">
                    <a href="{{ route('guru.template.download', ['type' => 'prestasi']) }}" class="w-full py-2 px-3 rounded-xl bg-white hover:bg-emerald-50 border border-emerald-300 text-emerald-800 font-bold text-xs flex items-center justify-between transition">
                        <span><i class="fa-solid fa-file-excel mr-1.5 text-emerald-600"></i> Template Prestasi</span>
                        <i class="fa-solid fa-arrow-down text-slate-400"></i>
                    </a>
                    <a href="{{ route('guru.template.download', ['type' => 'pelanggaran']) }}" class="w-full py-2 px-3 rounded-xl bg-white hover:bg-rose-50 border border-rose-300 text-rose-800 font-bold text-xs flex items-center justify-between transition">
                        <span><i class="fa-solid fa-file-excel mr-1.5 text-rose-600"></i> Template Pelanggaran</span>
                        <i class="fa-solid fa-arrow-down text-slate-400"></i>
                    </a>
                </div>
            </div>

            <!-- Petunjuk Kolom Excel -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm text-xs space-y-3">
                <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-blue-600"></i> Format Kolom di File Excel
                </h3>
                <p class="text-slate-500 text-[11px]">Pastikan urutan baris pertama adalah judul kolom:</p>
                
                <ol class="space-y-2 text-slate-700 pl-4 list-decimal">
                    <li><strong class="text-slate-900">Kolom A: NIS Siswa</strong> <br><span class="text-slate-400 text-[10px]">(Wajib, misal: 2026001)</span></li>
                    <li><strong class="text-slate-900">Kolom B: Nama Siswa</strong> <br><span class="text-slate-400 text-[10px]">(Nama santri, misal: Ahmad Fatih)</span></li>
                    <li><strong class="text-slate-900">Kolom C: Kelas</strong> <br><span class="text-slate-400 text-[10px]">(Misal: 7 SMP IT, 10 SMA IT, dll)</span></li>
                    <li><strong class="text-slate-900">Kolom D: Judul Catatan</strong> <br><span class="text-slate-400 text-[10px]">(Wajib, misal: Juara 1 Tahfidz)</span></li>
                    <li><strong class="text-slate-900">Kolom E: Poin</strong> <br><span class="text-slate-400 text-[10px]">(Wajib angka, misal: 50 atau 10)</span></li>
                    <li><strong class="text-slate-900">Kolom F: Tanggal</strong> <br><span class="text-slate-400 text-[10px]">(Opsional: YYYY-MM-DD, kosong = hari ini)</span></li>
                    <li><strong class="text-slate-900">Kolom G: Keterangan</strong> <br><span class="text-slate-400 text-[10px]">(Opsional rincian tambahan)</span></li>
                </ol>

                <div class="p-2.5 rounded-xl bg-forest-50 border border-forest-200 text-forest-800 text-[11px] leading-relaxed">
                    <i class="fa-solid fa-sparkles text-gold-500 mr-1"></i>
                    <strong>Fitur Pintar:</strong> Jika terdapat siswa baru yang belum terdaftar di database, sistem akan <strong>otomatis mendaftarkan</strong> siswa tersebut ke kelas yang bersangkutan!
                </div>
            </div>

        </div>

    </div>

    <!-- Preview Contoh Format Tabel Excel -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 overflow-hidden">
        <h3 class="font-bold text-slate-800 text-sm mb-3 flex items-center gap-2">
            <i class="fa-solid fa-table-cells text-emerald-600"></i> Contoh Tampilan Isi File Excel (Lengkap dengan Nama &amp; Kelas)
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border border-slate-200">
                <thead class="bg-slate-100 text-slate-700 font-bold">
                    <tr>
                        <th class="p-2.5 border border-slate-200 bg-emerald-50 text-emerald-900 whitespace-nowrap">A (NIS)</th>
                        <th class="p-2.5 border border-slate-200 bg-emerald-50 text-emerald-900 whitespace-nowrap">B (Nama Siswa)</th>
                        <th class="p-2.5 border border-slate-200 bg-emerald-50 text-emerald-900 whitespace-nowrap">C (Kelas)</th>
                        <th class="p-2.5 border border-slate-200 bg-emerald-50 text-emerald-900 whitespace-nowrap">D (Prestasi / Catatan)</th>
                        <th class="p-2.5 border border-slate-200 bg-emerald-50 text-emerald-900 whitespace-nowrap">E (Poin)</th>
                        <th class="p-2.5 border border-slate-200 bg-emerald-50 text-emerald-900 whitespace-nowrap">F (Tanggal)</th>
                        <th class="p-2.5 border border-slate-200 bg-emerald-50 text-emerald-900 whitespace-nowrap">G (Keterangan)</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    <tr>
                        <td class="p-2.5 border border-slate-200 font-mono font-bold text-emerald-800">2026001</td>
                        <td class="p-2.5 border border-slate-200 font-bold text-slate-800">Ahmad Fatih Pratama</td>
                        <td class="p-2.5 border border-slate-200"><span class="bg-slate-100 px-2 py-0.5 rounded font-semibold text-slate-700">7 SMP IT</span></td>
                        <td class="p-2.5 border border-slate-200">Juara 1 Lomba MTQ Tingkat Kota</td>
                        <td class="p-2.5 border border-slate-200 font-black text-emerald-700">+50</td>
                        <td class="p-2.5 border border-slate-200 font-mono">{{ now()->format('Y-m-d') }}</td>
                        <td class="p-2.5 border border-slate-200">Perwakilan SIT Izzuddin Palembang</td>
                    </tr>
                    <tr>
                        <td class="p-2.5 border border-slate-200 font-mono font-bold text-emerald-800">2026002</td>
                        <td class="p-2.5 border border-slate-200 font-bold text-slate-800">Fathimah Azzahra</td>
                        <td class="p-2.5 border border-slate-200"><span class="bg-slate-100 px-2 py-0.5 rounded font-semibold text-slate-700">8 SMP IT</span></td>
                        <td class="p-2.5 border border-slate-200">Hafalan Al-Quran Juz 30 Mutqin</td>
                        <td class="p-2.5 border border-slate-200 font-black text-emerald-700">+50</td>
                        <td class="p-2.5 border border-slate-200 font-mono">{{ now()->format('Y-m-d') }}</td>
                        <td class="p-2.5 border border-slate-200">Ujian tasmi sekali duduk nilai A</td>
                    </tr>
                    <tr>
                        <td class="p-2.5 border border-slate-200 font-mono font-bold text-rose-800">2026005</td>
                        <td class="p-2.5 border border-slate-200 font-bold text-slate-800">Muhammad Ziyad</td>
                        <td class="p-2.5 border border-slate-200"><span class="bg-slate-100 px-2 py-0.5 rounded font-semibold text-slate-700">10 SMA IT</span></td>
                        <td class="p-2.5 border border-slate-200">Terlambat Masuk Jam Pertama</td>
                        <td class="p-2.5 border border-slate-200 font-black text-rose-700">10</td>
                        <td class="p-2.5 border border-slate-200 font-mono">{{ now()->format('Y-m-d') }}</td>
                        <td class="p-2.5 border border-slate-200">Terlambat 15 menit</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('excel_file');
        const idleState = document.getElementById('dropzone-idle');
        const fileInfoState = document.getElementById('dropzone-file-info');
        const overlay = document.getElementById('dropzone-overlay');
        const fileNameEl = document.getElementById('file-name');
        const fileSizeEl = document.getElementById('file-size');
        const btnRemove = document.getElementById('btn-remove-file');
        const dragError = document.getElementById('drag-error');

        // Radio Tipe Poin switch styling
        const radioPrestasi = document.querySelector('input[name="type"][value="prestasi"]');
        const radioPelanggaran = document.querySelector('input[name="type"][value="pelanggaran"]');
        const labelPrestasi = document.getElementById('label-prestasi');
        const labelPelanggaran = document.getElementById('label-pelanggaran');

        function updateRadioStyles() {
            if (radioPrestasi && radioPrestasi.checked) {
                labelPrestasi.className = 'cursor-pointer border-2 border-emerald-500 bg-emerald-50/60 rounded-xl p-3 flex items-center gap-3 transition';
                labelPelanggaran.className = 'cursor-pointer border-2 border-slate-200 rounded-xl p-3 flex items-center gap-3 transition hover:bg-slate-50';
            } else if (radioPelanggaran && radioPelanggaran.checked) {
                labelPrestasi.className = 'cursor-pointer border-2 border-slate-200 rounded-xl p-3 flex items-center gap-3 transition hover:bg-slate-50';
                labelPelanggaran.className = 'cursor-pointer border-2 border-rose-500 bg-rose-50/60 rounded-xl p-3 flex items-center gap-3 transition';
            }
        }

        if (radioPrestasi && radioPelanggaran) {
            radioPrestasi.addEventListener('change', updateRadioStyles);
            radioPelanggaran.addEventListener('change', updateRadioStyles);
        }

        // Format ukuran file (Bytes -> KB / MB)
        function formatBytes(bytes, decimals = 1) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
        }

        // Tampilkan file terpilih di UI
        function displaySelectedFile(file) {
            if (!file) return;

            const validExtensions = ['.xlsx', '.csv'];
            const fileExt = '.' + file.name.split('.').pop().toLowerCase();

            if (!validExtensions.includes(fileExt)) {
                if (dragError) dragError.classList.remove('hidden');
                resetFileSelection();
                return;
            }

            if (dragError) dragError.classList.add('hidden');
            fileNameEl.textContent = file.name;
            fileSizeEl.textContent = formatBytes(file.size);

            idleState.classList.add('hidden');
            fileInfoState.classList.remove('hidden');
            dropzone.classList.remove('border-dashed', 'border-slate-300');
            dropzone.classList.add('border-emerald-500', 'bg-emerald-50/20');
        }

        // Reset pilihan file
        function resetFileSelection() {
            fileInput.value = '';
            idleState.classList.remove('hidden');
            fileInfoState.classList.add('hidden');
            dropzone.classList.add('border-dashed', 'border-slate-300');
            dropzone.classList.remove('border-emerald-500', 'bg-emerald-50/20');
        }

        // Klik pada dropzone untuk trigger dialog pilih file
        dropzone.addEventListener('click', function (e) {
            if (e.target === btnRemove || btnRemove.contains(e.target)) {
                e.stopPropagation();
                resetFileSelection();
                return;
            }
            fileInput.click();
        });

        // Event listener saat file dipilih melalui dialog browser
        fileInput.addEventListener('change', function () {
            if (this.files && this.files.length > 0) {
                displaySelectedFile(this.files[0]);
            }
        });

        // Cegah perilaku default browser untuk Drag & Drop pada seluruh window
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            window.addEventListener(eventName, function (e) {
                e.preventDefault();
                e.stopPropagation();
            }, false);
        });

        // Drag & Drop Handling pada Dropzone
        let dragCounter = 0;

        dropzone.addEventListener('dragenter', function (e) {
            e.preventDefault();
            e.stopPropagation();
            dragCounter++;
            overlay.classList.remove('hidden');
        });

        dropzone.addEventListener('dragover', function (e) {
            e.preventDefault();
            e.stopPropagation();
            overlay.classList.remove('hidden');
        });

        dropzone.addEventListener('dragleave', function (e) {
            e.preventDefault();
            e.stopPropagation();
            dragCounter--;
            if (dragCounter <= 0) {
                dragCounter = 0;
                overlay.classList.add('hidden');
            }
        });

        dropzone.addEventListener('drop', function (e) {
            e.preventDefault();
            e.stopPropagation();
            dragCounter = 0;
            overlay.classList.add('hidden');

            const dt = e.dataTransfer;
            const files = dt ? dt.files : null;

            if (files && files.length > 0) {
                const droppedFile = files[0];
                const validExtensions = ['.xlsx', '.csv'];
                const fileExt = '.' + droppedFile.name.split('.').pop().toLowerCase();

                if (!validExtensions.includes(fileExt)) {
                    if (dragError) dragError.classList.remove('hidden');
                    resetFileSelection();
                    return;
                }

                // Masukkan file yang di-drop ke input file element via DataTransfer
                try {
                    const dataTransferObj = new DataTransfer();
                    dataTransferObj.items.add(droppedFile);
                    fileInput.files = dataTransferObj.files;
                } catch (err) {
                    // Fallback jika browser versi lama
                    fileInput.files = files;
                }

                displaySelectedFile(droppedFile);
            }
        });
    });
</script>
@endpush
