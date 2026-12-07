@extends('layouts.app')

@section('title', 'Input Poin Gaya Excel')

@section('content')
<div class="max-w-7xl mx-auto space-y-5">

    <!-- Top Navigation & Shortcut Upload Excel -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <a href="{{ route('guru.points.index', $selectedClass ? ['class' => $selectedClass] : []) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-800 transition">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Poin
        </a>
        <a href="{{ route('guru.upload.index', $selectedClass ? ['class' => $selectedClass] : []) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-emerald-950 font-bold text-xs shadow-sm transition self-start sm:self-auto">
            <i class="fa-solid fa-file-excel"></i> Punya File Excel? Upload Langsung di Sini
        </a>
    </div>

    <!-- Header Card -->
    <div class="bg-gradient-to-r from-emerald-800 to-teal-800 rounded-2xl p-5 md:p-6 text-white shadow-md">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-white/15 border border-white/20 text-amber-300 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-table"></i>
            </div>
            <div>
                <h1 class="text-lg md:text-xl font-black">Input Poin Siswa Langsung (2 Kolom: Prestasi &amp; Pelanggaran)</h1>
                <p class="text-xs text-emerald-100 mt-0.5">
                    Pilih Kelas &amp; Siswa dari daftar Admin, lalu isi kolom <strong>Poin Prestasi (+)</strong> dan/atau <strong>Poin Pelanggaran (-)</strong> persis seperti mengisi Excel.
                </p>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            <div class="font-bold flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i> Mohon periksa kembali isian berikut:
            </div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Spreadsheet-like Form -->
    <form action="{{ route('guru.points.store') }}" method="POST" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        @csrf

        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 text-xs">
                <span class="font-bold text-slate-700"><i class="fa-solid fa-school text-emerald-600 mr-1"></i> Filter Daftar Siswa Per Kelas:</span>
                <select id="global-class-filter" onchange="filterAllStudentDropdowns(this.value)" class="px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $c)
                        <option value="{{ $c }}" {{ $selectedClass === $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
            </div>
            <button type="button" onclick="addExcelRow()" class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-xs cursor-pointer">
                <i class="fa-solid fa-plus"></i> Tambah Baris
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse" id="excel-input-table">
                <thead>
                    <tr class="bg-emerald-50/80 text-emerald-950 font-bold border-b border-slate-200">
                        <th class="p-2.5 border-r border-slate-200 text-center w-10">#</th>
                        <th class="p-2.5 border-r border-slate-200 min-w-[230px]">Nama Siswa &amp; Kelas *</th>
                        <th class="p-2.5 border-r border-slate-200 bg-emerald-100/70 text-emerald-900 w-32">Poin Prestasi (+)</th>
                        <th class="p-2.5 border-r border-slate-200 bg-rose-100/70 text-rose-900 w-36">Poin Pelanggaran (-)</th>
                        <th class="p-2.5 border-r border-slate-200 min-w-[230px]">Judul Catatan / Keterangan</th>
                        <th class="p-2.5 border-r border-slate-200 w-36">Tanggal *</th>
                        <th class="p-2.5 border-r border-slate-200 min-w-[150px]">Catatan Tambahan</th>
                        <th class="p-2.5 text-center w-12">Aksi</th>
                    </tr>
                </thead>
                <tbody id="excel-rows-body" class="divide-y divide-slate-200">
                    @php
                        $oldRows = old('rows', [
                            [
                                'student_id' => '',
                                'prestasi_points' => '',
                                'pelanggaran_points' => '',
                                'title' => '',
                                'date' => now()->format('Y-m-d'),
                                'description' => '',
                            ]
                        ]);
                    @endphp

                    @foreach ($oldRows as $idx => $r)
                        <tr class="excel-row hover:bg-slate-50/60" data-index="{{ $idx }}">
                            <td class="p-1.5 border-r border-slate-200 text-center font-bold text-slate-400 row-number">{{ $loop->iteration }}</td>
                            <td class="p-1.5 border-r border-slate-200">
                                <select name="rows[{{ $idx }}][student_id]" required class="student-select w-full px-2 py-1.5 text-xs rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach($students as $st)
                                        <option value="{{ $st->id }}" data-class="{{ $st->class_name }}" {{ ($r['student_id'] ?? '') == $st->id ? 'selected' : '' }}>
                                            {{ $st->name }} ({{ $st->class_name }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="p-1.5 border-r border-slate-200 bg-emerald-50/30">
                                <input type="number" name="rows[{{ $idx }}][prestasi_points]" value="{{ $r['prestasi_points'] ?? '' }}" min="0" placeholder="0" class="w-full px-2 py-1.5 text-xs font-bold text-emerald-700 text-center rounded-lg border border-emerald-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </td>
                            <td class="p-1.5 border-r border-slate-200 bg-rose-50/30">
                                <input type="number" name="rows[{{ $idx }}][pelanggaran_points]" value="{{ $r['pelanggaran_points'] ?? '' }}" min="0" placeholder="0" class="w-full px-2 py-1.5 text-xs font-bold text-rose-700 text-center rounded-lg border border-rose-200 focus:ring-2 focus:ring-rose-500 focus:outline-none">
                            </td>
                            <td class="p-1.5 border-r border-slate-200">
                                <input type="text" name="rows[{{ $idx }}][title]" value="{{ $r['title'] ?? '' }}" placeholder="Ketik catatan langsung..." class="w-full px-2 py-1.5 text-xs rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </td>
                            <td class="p-1.5 border-r border-slate-200">
                                <input type="date" name="rows[{{ $idx }}][date]" value="{{ $r['date'] ?? now()->format('Y-m-d') }}" required class="w-full px-2 py-1.5 text-xs rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </td>
                            <td class="p-1.5 border-r border-slate-200">
                                <input type="text" name="rows[{{ $idx }}][description]" value="{{ $r['description'] ?? '' }}" placeholder="Opsional..." class="w-full px-2 py-1.5 text-xs rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </td>
                            <td class="p-1.5 text-center">
                                <button type="button" onclick="removeExcelRow(this)" class="w-7 h-7 rounded-lg text-rose-500 hover:bg-rose-50 hover:text-rose-700 transition inline-flex items-center justify-center cursor-pointer" title="Hapus baris">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer Actions -->
        <div class="px-5 py-4 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3">
            <button type="button" onclick="addExcelRow()" class="w-full sm:w-auto px-4 py-2 rounded-xl border border-emerald-600 text-emerald-700 hover:bg-emerald-50 text-xs font-bold transition flex items-center justify-center gap-1.5 cursor-pointer">
                <i class="fa-solid fa-plus"></i> Tambah Baris Lagi
            </button>

            <div class="flex items-center gap-2.5 w-full sm:w-auto justify-end">
                <a href="{{ route('guru.points.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-xs font-bold hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-extrabold shadow-md transition flex items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Semua Data
                </button>
            </div>
        </div>
    </form>

</div>
@endsection

@push('scripts')
<script>
    const allStudents = @json($students->map(fn ($s) => ['id' => $s->id, 'name' => $s->name, 'class_name' => $s->class_name]));
    const todayDate = @json(now()->format('Y-m-d'));
    let rowCounter = {{ count($oldRows) }};

    function buildStudentOptionsHtml(selectedClass, currentVal = '') {
        let html = '<option value="">-- Pilih Siswa --</option>';
        allStudents.forEach(st => {
            if (!selectedClass || st.class_name === selectedClass) {
                const selected = String(st.id) === String(currentVal) ? 'selected' : '';
                html += `<option value="${st.id}" ${selected}>${st.name} (${st.class_name})</option>`;
            }
        });
        return html;
    }

    function filterAllStudentDropdowns(selectedClass) {
        document.querySelectorAll('.student-select').forEach(select => {
            const currentVal = select.value;
            select.innerHTML = buildStudentOptionsHtml(selectedClass, currentVal);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const initialClass = document.getElementById('global-class-filter')?.value || '';
        if (initialClass) {
            filterAllStudentDropdowns(initialClass);
        }
    });

    function addExcelRow() {
        const tbody = document.getElementById('excel-rows-body');
        const idx = rowCounter++;
        const selectedClass = document.getElementById('global-class-filter')?.value || '';
        const tr = document.createElement('tr');
        tr.className = 'excel-row hover:bg-slate-50/60';
        tr.setAttribute('data-index', idx);

        tr.innerHTML = `
            <td class="p-1.5 border-r border-slate-200 text-center font-bold text-slate-400 row-number"></td>
            <td class="p-1.5 border-r border-slate-200">
                <select name="rows[${idx}][student_id]" required class="student-select w-full px-2 py-1.5 text-xs rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    ${buildStudentOptionsHtml(selectedClass)}
                </select>
            </td>
            <td class="p-1.5 border-r border-slate-200 bg-emerald-50/30">
                <input type="number" name="rows[${idx}][prestasi_points]" min="0" placeholder="0" class="w-full px-2 py-1.5 text-xs font-bold text-emerald-700 text-center rounded-lg border border-emerald-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </td>
            <td class="p-1.5 border-r border-slate-200 bg-rose-50/30">
                <input type="number" name="rows[${idx}][pelanggaran_points]" min="0" placeholder="0" class="w-full px-2 py-1.5 text-xs font-bold text-rose-700 text-center rounded-lg border border-rose-200 focus:ring-2 focus:ring-rose-500 focus:outline-none">
            </td>
            <td class="p-1.5 border-r border-slate-200">
                <input type="text" name="rows[${idx}][title]" placeholder="Ketik catatan langsung..." class="w-full px-2 py-1.5 text-xs rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </td>
            <td class="p-1.5 border-r border-slate-200">
                <input type="date" name="rows[${idx}][date]" value="${todayDate}" required class="w-full px-2 py-1.5 text-xs rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </td>
            <td class="p-1.5 border-r border-slate-200">
                <input type="text" name="rows[${idx}][description]" placeholder="Opsional..." class="w-full px-2 py-1.5 text-xs rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </td>
            <td class="p-1.5 text-center">
                <button type="button" onclick="removeExcelRow(this)" class="w-7 h-7 rounded-lg text-rose-500 hover:bg-rose-50 hover:text-rose-700 transition inline-flex items-center justify-center cursor-pointer" title="Hapus baris">
                    <i class="fa-solid fa-trash-can text-xs"></i>
                </button>
            </td>
        `;

        tbody.appendChild(tr);
        renumberExcelRows();
    }

    function removeExcelRow(button) {
        const rows = document.querySelectorAll('#excel-rows-body .excel-row');
        if (rows.length <= 1) {
            alert('Minimal harus ada 1 baris data.');
            return;
        }
        button.closest('tr').remove();
        renumberExcelRows();
    }

    function renumberExcelRows() {
        document.querySelectorAll('#excel-rows-body .row-number').forEach((cell, index) => {
            cell.textContent = index + 1;
        });
    }
</script>
@endpush
