@extends('layouts.app')

@section('title', 'Portal Resmi & Display Poin Siswa - SIT Izzuddin Palembang')

@section('content')
<div class="space-y-8">

    <!-- ═══════════════════════════════════════════
         1. ISLAMIC CALLIGRAPHY & MOTTO BANNER
    ═══════════════════════════════════════════ -->
    <div class="rounded-2xl p-4 sm:p-5 text-center text-white relative overflow-hidden shadow-md"
         style="background: linear-gradient(135deg, #052e16 0%, #14532d 50%, #166534 100%);">
        <div class="relative z-10 space-y-2">
            <!-- Basmalah Kaligrafi -->
            <div class="font-arabic text-2xl sm:text-3xl font-bold text-gold-300 tracking-wide select-none">
                بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ
            </div>
            
            <!-- Kalam Hikmah / Hadits Tahfidz -->
            <p class="font-arabic text-base sm:text-lg text-emerald-100">
                « خَيْرُكُمْ مَنْ تَعَلَّمَ الْقُرْآنَ وَعَلَّمَهُ »
            </p>
            <p class="text-[11px] sm:text-xs text-green-200 font-medium">
                "Sebaik-baik kalian adalah yang mempelajari Al-Qur'an dan mengajarkannya." <span class="text-gold-400 font-bold">(HR. Bukhari)</span>
            </p>

            <div class="pt-1 flex flex-wrap items-center justify-center gap-2 text-[11px]">
                <span class="bg-white/10 px-3 py-0.5 rounded-full border border-white/15 text-gold-300 font-bold">
                    <i class="fa-solid fa-star text-[10px] mr-1"></i> Sekolah Para Huffazh
                </span>
                <span class="bg-white/10 px-3 py-0.5 rounded-full border border-white/15 text-green-100 font-semibold">
                    <i class="fa-solid fa-quote-left text-[10px] mr-1"></i> Menjadi Keluarga Allah, Barisan Rasulullah SAW
                </span>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════
         2. HERO HEADER / DISPLAY BANNER
    ═══════════════════════════════════════════ -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-700 to-emerald-900 p-6 md:p-8 text-white shadow-lg">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-start sm:items-center gap-4 max-w-2xl">
                <!-- Logo Asli SIT Izzuddin -->
                <div class="w-16 h-16 sm:w-20 sm:h-20 shrink-0 p-2.5 rounded-2xl bg-white/15 border border-white/20 shadow-md backdrop-blur-sm flex items-center justify-center">
                    <img src="{{ asset('images/logo-izzudin.png') }}" alt="Logo SIT Izzuddin Palembang" class="w-full h-full object-contain drop-shadow">
                </div>
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-gold-300 text-xs font-semibold uppercase tracking-wider mb-2 border border-white/20">
                        <i class="fa-solid fa-bullhorn"></i> Portal Resmi · Yayasan Ma'had Izzuddin
                    </div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">SIT IZZUDDIN PALEMBANG</h1>
                    <p class="mt-1 text-emerald-100 text-sm leading-relaxed">
                        Sistem Informasi Profil Sekolah &amp; Pemantauan Poin Prestasi, Tahfidz Al-Qur'an, serta Ketertiban Santri secara Transparan dan Berkeadilan.
                    </p>
                </div>
            </div>

            <!-- Jam Realtime & Quick Actions -->
            <div class="bg-black/20 backdrop-blur-sm p-4 rounded-xl border border-white/10 flex flex-col items-center justify-center min-w-[200px] shrink-0">
                <div class="text-xs text-emerald-200 font-medium uppercase tracking-wider">Waktu Realtime</div>
                <div id="liveClock" class="text-2xl font-black text-amber-300 tracking-wider my-1">--:--:--</div>
                <div class="text-xs text-white/80" id="liveDate">{{ now()->isoFormat('dddd, D MMMM Y') }}</div>
            </div>
        </div>

        <!-- Background subtle glow -->
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
    </div>

    <!-- ═══════════════════════════════════════════
         3. COMPANY PROFILE: TENTANG SIT IZZUDDIN
    ═══════════════════════════════════════════ -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-card p-6 md:p-8">
        <div class="max-w-4xl mx-auto space-y-6">
            <!-- Header Section -->
            <div class="text-center">
                <span class="inline-block px-3 py-1 rounded-full bg-forest-50 border border-forest-200 text-forest-800 text-xs font-bold uppercase tracking-wider mb-2">
                    <i class="fa-solid fa-landmark text-gold-500 mr-1.5"></i> Profil Yayasan Ma'had Izzuddin
                </span>
                <h2 class="text-2xl md:text-3xl font-black text-slate-800 tracking-tight">
                    Mencetak Generasi Berakhlak Qur'ani &amp; Unggul Sains-Teknologi
                </h2>
                <p class="text-slate-500 text-sm max-w-2xl mx-auto mt-2 leading-relaxed">
                    Didirikan pada tahun 2002 di Kota Palembang, <strong>Sekolah Islam Terpadu (SIT) Izzuddin</strong> merupakan lembaga pendidikan Islam terpadu pelopor di Sumatera Selatan yang memadukan kurikulum nasional, penguatan karakter islami, dan program unggulan tahfidz Al-Qur'an.
                </p>
            </div>

            <!-- Visi & Misi Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
                <!-- Kartu Visi -->
                <div class="rounded-2xl p-5 border border-forest-200 flex flex-col justify-between"
                     style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);">
                    <div>
                        <div class="flex items-center gap-2.5 text-forest-800 font-extrabold text-sm uppercase tracking-wide mb-2">
                            <div class="w-8 h-8 rounded-lg bg-forest-700 text-gold-300 flex items-center justify-center text-sm shadow-sm">
                                <i class="fa-solid fa-eye"></i>
                            </div>
                            <span>Visi Resmi</span>
                        </div>
                        <p class="text-xs sm:text-sm text-forest-950 font-semibold leading-relaxed mt-2 italic">
                            "Menjadi Lembaga Pendidikan Islam yang mencetak Generasi yang Mengenal Allah dan Rasul-Nya, menguasai Sains dan Teknologi sehingga tegak Kejayaan Islam dan Kaum Muslimin."
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-forest-200/80 flex items-center justify-between text-[11px] text-forest-700 font-bold">
                        <span>SIT Izzuddin Palembang</span>
                        <i class="fa-solid fa-certificate text-gold-600"></i>
                    </div>
                </div>

                <!-- Kartu 3 Pilar Keunggulan -->
                <div class="rounded-2xl p-5 border border-amber-200 flex flex-col justify-between"
                     style="background: linear-gradient(135deg, #fefce8 0%, #fef9c3 100%);">
                    <div>
                        <div class="flex items-center gap-2.5 text-amber-900 font-extrabold text-sm uppercase tracking-wide mb-2">
                            <div class="w-8 h-8 rounded-lg bg-amber-500 text-white flex items-center justify-center text-sm shadow-sm">
                                <i class="fa-solid fa-gem"></i>
                            </div>
                            <span>3 Pilar Keunggulan</span>
                        </div>
                        <ul class="text-xs sm:text-sm text-amber-950 space-y-2 mt-2 font-medium">
                            <li class="flex items-start gap-2">
                                <i class="fa-solid fa-circle-check text-forest-600 mt-1 shrink-0 text-xs"></i>
                                <span><strong>Al-Qur'an (Tahsin &amp; Tahfidz):</strong> Menghafal, memahami, dan berinteraksi intensif dengan Al-Qur'an.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fa-solid fa-circle-check text-forest-600 mt-1 shrink-0 text-xs"></i>
                                <span><strong>Karakter &amp; Adab Islami:</strong> Menanamkan pembiasaan shalat berjemaah, dhuha, adab santri, dan kemandirian.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fa-solid fa-circle-check text-forest-600 mt-1 shrink-0 text-xs"></i>
                                <span><strong>Sains &amp; Teknologi:</strong> Kompetitif dalam olimpiade, sains modern, dan teknologi informasi masa kini.</span>
                            </li>
                        </ul>
                    </div>
                    <div class="mt-4 pt-3 border-t border-amber-200/80 flex items-center justify-between text-[11px] text-amber-800 font-bold">
                        <span>Pilar Pendidikan Terpadu</span>
                        <i class="fa-solid fa-star text-amber-500"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════
         4. UNIT PENDIDIKAN FORMAL (TK, SD, SMP, SMA, ASRAMA)
    ═══════════════════════════════════════════ -->
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
                <span class="text-xs font-bold text-forest-700 uppercase tracking-wider">Jenjang Lengkap</span>
                <h2 class="text-xl md:text-2xl font-black text-slate-800 tracking-tight flex items-center gap-2">
                    <i class="fa-solid fa-school text-forest-700"></i>
                    Unit Pendidikan SIT Izzuddin Palembang
                </h2>
            </div>
            <a href="https://ppdb.izzuddin.sch.id" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 text-xs font-extrabold text-forest-800 bg-gold-400 hover:bg-gold-300 px-3.5 py-2 rounded-xl transition-all shadow-sm">
                <i class="fa-solid fa-user-plus"></i> Informasi Pendaftaran (PPDB) Online <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- 1. TK IT -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-card hover:shadow-card-hover transition-all flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-pink-50 border border-pink-100 text-pink-600 flex items-center justify-center text-xl mb-3 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-shapes"></i>
                    </div>
                    <div class="text-[10px] font-bold text-pink-600 uppercase tracking-wider">Usia Dini</div>
                    <h3 class="text-base font-black text-slate-800 mt-0.5">TK IT Izzuddin</h3>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Pendidikan usia dini berfokus pada pembiasaan adab, pengenalan huruf hijaiyah, tahsin dasar, motorik, dan doa harian dengan metode riang gembira.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400 font-semibold">
                    <span>Telp: (0711) 416984</span>
                    <i class="fa-solid fa-circle-check text-pink-500"></i>
                </div>
            </div>

            <!-- 2. SD IT -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-card hover:shadow-card-hover transition-all flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center text-xl mb-3 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-book-open-reader"></i>
                    </div>
                    <div class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">Sekolah Dasar</div>
                    <h3 class="text-base font-black text-slate-800 mt-0.5">SD IT Izzuddin</h3>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Pondasi akademik kuat, kurikulum terpadu nasional, target hafalan Al-Qur'an Juz 30 &amp; 29, pembiasaan shalat berjemaah &amp; dhuha harian.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400 font-semibold">
                    <span>Telp: (0711) 420411</span>
                    <i class="fa-solid fa-circle-check text-blue-500"></i>
                </div>
            </div>

            <!-- 3. SMP IT -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-card hover:shadow-card-hover transition-all flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-teal-50 border border-teal-100 text-teal-600 flex items-center justify-center text-xl mb-3 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div class="text-[10px] font-bold text-teal-600 uppercase tracking-wider">Menengah Pertama</div>
                    <h3 class="text-base font-black text-slate-800 mt-0.5">SMP IT Izzuddin</h3>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Target tahfidz 5-10 juz, penguasaan bahasa Arab &amp; Inggris, penguatan sains, kepemimpinan (OSIS/Pramuka), dan pembinaan aqidah kokoh.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400 font-semibold">
                    <span>Telp: (0711) 442781</span>
                    <i class="fa-solid fa-circle-check text-teal-500"></i>
                </div>
            </div>

            <!-- 4. SMA IT -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-card hover:shadow-card-hover transition-all flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-purple-50 border border-purple-100 text-purple-600 flex items-center justify-center text-xl mb-3 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>
                    <div class="text-[10px] font-bold text-purple-600 uppercase tracking-wider">Menengah Atas</div>
                    <h3 class="text-base font-black text-slate-800 mt-0.5">SMA IT Izzuddin</h3>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Kaderisasi calon ulama dan cendekiawan muslim, bimbingan intensif tembus PTN unggulan, kedinasan, serta universitas terkemuka di Timur Tengah.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400 font-semibold">
                    <span>Telp: (0711) 442781</span>
                    <i class="fa-solid fa-circle-check text-purple-500"></i>
                </div>
            </div>

            <!-- 5. Asrama Tahfidz -->
            <div class="bg-white rounded-2xl border border-forest-300 p-5 shadow-card hover:shadow-card-hover transition-all flex flex-col justify-between group bg-gradient-to-b from-white to-forest-50/60">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-forest-100 border border-forest-200 text-forest-700 flex items-center justify-center text-xl mb-3 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-mosque"></i>
                    </div>
                    <div class="text-[10px] font-black text-forest-700 uppercase tracking-wider">Program Unggulan</div>
                    <h3 class="text-base font-black text-forest-900 mt-0.5">Asrama Tahfidz</h3>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                        Program boarding school intensif menghafal 30 Juz Al-Qur'an, pembinaan ruhiyah 24 jam, kemandirian santri, dan tahsin bersanad.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-forest-200 flex items-center justify-between text-[11px] text-forest-800 font-bold">
                    <span>Keluarga Huffazh</span>
                    <i class="fa-solid fa-quran text-gold-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════
         5. LEMBAGA PENDUKUNG & FASILITAS YAYASAN
    ═══════════════════════════════════════════ -->
    <div class="bg-slate-100/80 rounded-2xl p-5 border border-slate-200/80">
        <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2">
            <i class="fa-solid fa-layer-group text-forest-700"></i> Lembaga Khusus &amp; Fasilitas Pendukung Yayasan Ma'had Izzuddin:
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
            <div class="bg-white p-3.5 rounded-xl border border-slate-200 flex items-center gap-3">
                <i class="fa-solid fa-quran text-forest-700 text-xl"></i>
                <div>
                    <div class="font-extrabold text-slate-800">LTTQ Izzuddin</div>
                    <p class="text-[10px] text-slate-400">Lembaga Tahsin &amp; Tahfidz</p>
                </div>
            </div>
            <div class="bg-white p-3.5 rounded-xl border border-slate-200 flex items-center gap-3">
                <i class="fa-solid fa-hand-holding-heart text-amber-600 text-xl"></i>
                <div>
                    <div class="font-extrabold text-slate-800">LDMI</div>
                    <p class="text-[10px] text-slate-400">Lembaga Dakwah Mahad</p>
                </div>
            </div>
            <div class="bg-white p-3.5 rounded-xl border border-slate-200 flex items-center gap-3">
                <i class="fa-solid fa-kaaba text-blue-600 text-xl"></i>
                <div>
                    <div class="font-extrabold text-slate-800">Masjid Yasin Thoha</div>
                    <p class="text-[10px] text-slate-400">Pusat Ibadah &amp; Pembinaan</p>
                </div>
            </div>
            <div class="bg-white p-3.5 rounded-xl border border-slate-200 flex items-center gap-3">
                <i class="fa-solid fa-scale-balanced text-teal-600 text-xl"></i>
                <div>
                    <div class="font-extrabold text-slate-800">BMT Izzuddin</div>
                    <p class="text-[10px] text-slate-400">Ekonomi Syariah Umat</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════
         6. PROGRAM UNGGULAN & EKSTRAKURIKULER
    ═══════════════════════════════════════════ -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-card p-6 md:p-8">
        <div class="max-w-4xl mx-auto space-y-6">
            <div class="text-center">
                <span class="inline-block px-3 py-1 rounded-full bg-forest-50 border border-forest-200 text-forest-800 text-xs font-bold uppercase tracking-wider mb-2">
                    <i class="fa-solid fa-medal text-gold-500 mr-1.5"></i> Karakter &amp; Pembinaan
                </span>
                <h2 class="text-2xl md:text-3xl font-black text-slate-800 tracking-tight">
                    Program Unggulan SIT Izzuddin Palembang
                </h2>
                <p class="text-slate-500 text-sm max-w-2xl mx-auto mt-2 leading-relaxed">
                    Mempersiapkan generasi muslim berakhlak mulia, tangguh, mandiri, dan berwawasan global melalui program kurikuler dan ekstrakurikuler terpadu.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
                <!-- 1 -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 hover:bg-forest-50/50 hover:border-forest-200 transition-all">
                    <div class="w-10 h-10 rounded-lg bg-forest-700 text-gold-300 flex items-center justify-center text-lg mb-3 shadow-sm">
                        <i class="fa-solid fa-quran"></i>
                    </div>
                    <h3 class="font-bold text-slate-800 text-sm">Tahfidz Camp &amp; Mukhayyam</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Karantina intensif Al-Qur'an untuk akselerasi hafalan santri dengan bimbingan asatidz bersanad.
                    </p>
                </div>

                <!-- 2 -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 hover:bg-forest-50/50 hover:border-forest-200 transition-all">
                    <div class="w-10 h-10 rounded-lg bg-blue-600 text-white flex items-center justify-center text-lg mb-3 shadow-sm">
                        <i class="fa-solid fa-microchip"></i>
                    </div>
                    <h3 class="font-bold text-slate-800 text-sm">Sains, IT &amp; Robotika</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Eksplorasi sains, bimbingan olimpiade (KSM/OSN), pengenalan coding dan teknologi komputer modern.
                    </p>
                </div>

                <!-- 3 -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 hover:bg-forest-50/50 hover:border-forest-200 transition-all">
                    <div class="w-10 h-10 rounded-lg bg-amber-500 text-white flex items-center justify-center text-lg mb-3 shadow-sm">
                        <i class="fa-solid fa-campground"></i>
                    </div>
                    <h3 class="font-bold text-slate-800 text-sm">Pramuka SIT &amp; Leadership</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Kepanduan Sekolah Islam Terpadu untuk membina kepemimpinan, kedisiplinan, kemandirian, dan kepedulian sosial.
                    </p>
                </div>

                <!-- 4 -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 hover:bg-forest-50/50 hover:border-forest-200 transition-all">
                    <div class="w-10 h-10 rounded-lg bg-teal-600 text-white flex items-center justify-center text-lg mb-3 shadow-sm">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>
                    <h3 class="font-bold text-slate-800 text-sm">Panahan &amp; Olahraga Sunnah</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Melatih fokus, ketangkasan fisik, dan kesehatan jasmani santri sesuai anjuran sunnah Rasulullah SAW.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════
         7. PORTAL AKSES CEPAT SISTEM INFORMASI
    ═══════════════════════════════════════════ -->
    <div class="rounded-2xl p-6 md:p-8 text-white shadow-lg relative overflow-hidden"
         style="background: linear-gradient(135deg, #052e16 0%, #14532d 50%, #166534 100%);">
        <div class="relative z-10 max-w-4xl mx-auto">
            <div class="text-center mb-6">
                <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-gold-300 text-xs font-bold uppercase tracking-wider mb-2 border border-white/15">
                    <i class="fa-solid fa-door-open mr-1"></i> Layanan Terpadu
                </span>
                <h2 class="text-2xl md:text-3xl font-black text-white tracking-tight">
                    Portal Informasi &amp; Layanan Akademik
                </h2>
                <p class="text-green-100 text-xs sm:text-sm mt-1 max-w-xl mx-auto">
                    Akses khusus santri, asatidz, dan wali santri untuk memantau capaian prestasi dan layanan resmi SIT Izzuddin Palembang.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Portal Santri / Siswa -->
                <div class="bg-white/10 backdrop-blur-md border border-white/20 p-5 rounded-2xl flex flex-col justify-between hover:bg-white/15 transition-all">
                    <div>
                        <div class="w-11 h-11 rounded-xl bg-gold-400 text-forest-950 flex items-center justify-center text-xl font-bold mb-3 shadow-sm">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <h3 class="font-extrabold text-white text-base">Portal Santri / Siswa</h3>
                        <p class="text-xs text-green-100 mt-1.5 leading-relaxed">
                            Masuk dengan NIS Anda untuk melihat riwayat prestasi, capaian tahfidz, predikat bintang, dan catatan kedisiplinan pribadi secara aman.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-white/15">
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-xs font-bold text-gold-300 hover:text-white transition-colors">
                            Masuk Portal Santri <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <!-- Portal Pendidik / Asatidz -->
                <div class="bg-white/10 backdrop-blur-md border border-white/20 p-5 rounded-2xl flex flex-col justify-between hover:bg-white/15 transition-all">
                    <div>
                        <div class="w-11 h-11 rounded-xl bg-white text-forest-800 flex items-center justify-center text-xl font-bold mb-3 shadow-sm">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                        <h3 class="font-extrabold text-white text-base">Portal Asatidz &amp; Guru</h3>
                        <p class="text-xs text-green-100 mt-1.5 leading-relaxed">
                            Panel pencatatan capaian santri, penilaian ketertiban harian, dan upload rekapitulasi poin santri via file Excel.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-white/15">
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-xs font-bold text-gold-300 hover:text-white transition-colors">
                            Masuk Panel Guru <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <!-- Pendaftaran PPDB Online -->
                <div class="bg-white/10 backdrop-blur-md border border-white/20 p-5 rounded-2xl flex flex-col justify-between hover:bg-white/15 transition-all">
                    <div>
                        <div class="w-11 h-11 rounded-xl bg-yellow-300 text-forest-950 flex items-center justify-center text-xl font-bold mb-3 shadow-sm">
                            <i class="fa-solid fa-globe"></i>
                        </div>
                        <h3 class="font-extrabold text-white text-base">Penerimaan Murid Baru (PPDB)</h3>
                        <p class="text-xs text-green-100 mt-1.5 leading-relaxed">
                            Pendaftaran online murid baru untuk seluruh jenjang: TK IT, SD IT, SMP IT, SMA IT, dan Asrama Tahfidz Al-Qur'an.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-white/15">
                        <a href="https://ppdb.izzuddin.sch.id" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-xs font-bold text-gold-300 hover:text-white transition-colors">
                            Buka ppdb.izzuddin.sch.id <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // Live Clock for display TV
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('liveClock').textContent = `${hours}:${minutes}:${seconds}`;
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>
@endpush
