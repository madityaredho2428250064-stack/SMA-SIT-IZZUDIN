<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Display Poin Siswa') - Yayasan Izzudin</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-izzudin.png') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        forest: {
                            50:  '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                            950: '#052e16',
                        },
                        gold: {
                            300: '#fde047',
                            400: '#facc15',
                            500: '#eab308',
                            600: '#ca8a04',
                        }
                    },
                    boxShadow: {
                        'card': '0 1px 3px 0 rgba(0,0,0,.06), 0 1px 2px -1px rgba(0,0,0,.06)',
                        'card-hover': '0 4px 16px -2px rgba(0,0,0,.10), 0 2px 6px -2px rgba(0,0,0,.06)',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; }
        .font-arabic { font-family: 'Amiri', serif; }

        /* ---- Navbar glassmorphism shimmer ---- */
        .nav-bar {
            background: linear-gradient(135deg, #14532d 0%, #166534 40%, #15803d 70%, #166534 100%);
            border-bottom: 1px solid rgba(255,255,255,.08);
            box-shadow: 0 4px 24px -4px rgba(0,0,0,.35);
        }
        .nav-bar::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,.04) 50%, transparent 100%);
            pointer-events: none;
        }

        /* ---- Logo star animation ---- */
        .logo-star { animation: logoPulse 4s ease-in-out infinite; }
        @keyframes logoPulse {
            0%,100% { filter: drop-shadow(0 0 4px rgba(250,204,21,.5)); }
            50%      { filter: drop-shadow(0 0 10px rgba(250,204,21,.9)); }
        }

        /* ---- Nav active pill ---- */
        .nav-link-active {
            background: rgba(255,255,255,.18);
            backdrop-filter: blur(4px);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.2);
        }

        /* ---- Stat card hover lift ---- */
        .stat-card {
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px -4px rgba(0,0,0,.12);
        }

        /* ---- Table row hover ---- */
        tbody tr { transition: background .15s; }

        /* ---- Scrollbar thin ---- */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 99px; }
    </style>
</head>
<body class="min-h-screen flex flex-col text-slate-800">

    <!-- ========== TOP INFO BAR (Sesuai izzuddin.sch.id) ========== -->
    <div class="bg-forest-950 text-green-200 text-[11px] py-1.5 px-4 border-b border-forest-900 hidden sm:block">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-4">
                <span class="flex items-center gap-1.5">
                    <i class="fa-solid fa-location-dot text-gold-400"></i>
                    Jl. Demang Lebar Daun No. 268, Palembang
                </span>
                <span class="flex items-center gap-1.5">
                    <i class="fa-solid fa-phone text-gold-400"></i>
                    (0711) 442781 / 420411
                </span>
                <span class="text-green-300 font-semibold italic hidden lg:inline">
                    "Menjadi Keluarga Allah, Barisan Rasulullah"
                </span>
            </div>
            <div class="flex items-center gap-3">
                <a href="https://izzuddin.sch.id" target="_blank" rel="noopener noreferrer" class="hover:text-gold-300 transition-colors flex items-center gap-1">
                    <i class="fa-solid fa-globe text-gold-400"></i> Website Utama: izzuddin.sch.id
                </a>
                <span>|</span>
                <span class="bg-forest-800 text-gold-300 px-2 py-0.5 rounded text-[10px] font-bold">
                    TK · SD · SMP · SMA · Tahfidz
                </span>
            </div>
        </div>
    </div>

    <!-- ========== NAVBAR ========== -->
    <header class="nav-bar sticky top-0 z-50 relative text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[64px]">

                <!-- ── Brand / Logo ── -->
                <a href="{{ route('display.index') }}" class="flex items-center gap-3 group select-none">
                    <!-- Logo Asli Yayasan Izzuddin -->
                    <div class="w-11 h-11 shrink-0 flex items-center justify-center p-1 rounded-xl bg-white/10 border border-white/20 group-hover:scale-105 transition-all shadow-md">
                        <img src="{{ asset('images/logo-izzudin.png') }}" alt="Logo SIT Izzuddin Palembang" class="w-full h-full object-contain drop-shadow">
                    </div>

                    <!-- Text Identitas Resmi -->
                    <div class="leading-tight">
                        <div class="text-base font-black tracking-tight text-white group-hover:text-gold-300 transition-colors flex items-center gap-2">
                            <span>SIT IZZUDDIN PALEMBANG</span>
                        </div>
                        <div class="text-[11px] text-green-200 font-medium tracking-wide">
                            Yayasan Ma'had Izzuddin · Portal Poin Siswa
                        </div>
                    </div>
                </a>

                <!-- ── Navigation Links (desktop) ── -->
                <nav class="hidden md:flex items-center gap-0.5">
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="px-3 py-1.5 rounded-lg text-[13px] font-semibold transition-all
                                      {{ request()->routeIs('admin.dashboard') ? 'nav-link-active text-white' : 'text-green-100 hover:bg-white/10 hover:text-white' }}">
                                <i class="fa-solid fa-gauge mr-1 text-xs"></i> Dashboard
                            </a>
                            <a href="{{ route('admin.students.index') }}"
                               class="px-3 py-1.5 rounded-lg text-[13px] font-semibold transition-all
                                      {{ request()->routeIs('admin.students.*') ? 'nav-link-active text-white' : 'text-green-100 hover:bg-white/10 hover:text-white' }}">
                                <i class="fa-solid fa-users mr-1 text-xs"></i> Siswa
                            </a>
                            <a href="{{ route('admin.teachers.index') }}"
                               class="px-3 py-1.5 rounded-lg text-[13px] font-semibold transition-all
                                      {{ request()->routeIs('admin.teachers.*') ? 'nav-link-active text-white' : 'text-green-100 hover:bg-white/10 hover:text-white' }}">
                                <i class="fa-solid fa-chalkboard-user mr-1 text-xs"></i> Guru
                            </a>
                            <a href="{{ route('admin.categories.index') }}"
                               class="px-3 py-1.5 rounded-lg text-[13px] font-semibold transition-all
                                      {{ request()->routeIs('admin.categories.*') ? 'nav-link-active text-white' : 'text-green-100 hover:bg-white/10 hover:text-white' }}">
                                <i class="fa-solid fa-tags mr-1 text-xs"></i> Kategori
                            </a>
                        @endif

                        @if(Auth::user()->isGuru())
                            <a href="{{ route('guru.dashboard') }}"
                               class="px-3 py-1.5 rounded-lg text-[13px] font-semibold transition-all
                                      {{ request()->routeIs('guru.dashboard') ? 'nav-link-active text-white' : 'text-green-100 hover:bg-white/10 hover:text-white' }}">
                                <i class="fa-solid fa-book-open mr-1 text-xs"></i> Dashboard
                            </a>
                            <a href="{{ route('guru.points.index') }}"
                               class="px-3 py-1.5 rounded-lg text-[13px] font-semibold transition-all
                                      {{ request()->routeIs('guru.points.*') ? 'nav-link-active text-white' : 'text-green-100 hover:bg-white/10 hover:text-white' }}">
                                <i class="fa-solid fa-clipboard-list mr-1 text-xs"></i> Data Poin
                            </a>

                        @endif

                        @if(Auth::user()->isSiswa())
                            <a href="{{ route('siswa.dashboard') }}"
                               class="px-3 py-1.5 rounded-lg text-[13px] font-semibold transition-all
                                      {{ request()->routeIs('siswa.*') ? 'nav-link-active text-white' : 'text-green-100 hover:bg-white/10 hover:text-white' }}">
                                <i class="fa-solid fa-id-card mr-1 text-gold-400 text-xs"></i> Poin Saya
                            </a>
                        @endif
                    @endauth
                </nav>

                <!-- ── User / Login ── -->
                <div class="flex items-center gap-2.5">
                    @auth
                        <!-- Avatar + name -->
                        <div class="hidden sm:flex items-center gap-2 bg-white/10 px-2.5 py-1.5 rounded-xl border border-white/15">
                            <div class="w-6 h-6 rounded-lg bg-gold-400 text-forest-900 flex items-center justify-center text-xs font-black shrink-0">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="leading-none">
                                <div class="text-[11px] font-bold text-white">{{ Str::limit(Auth::user()->name, 16) }}</div>
                                <div class="text-[10px] mt-0.5 font-semibold capitalize
                                    {{ Auth::user()->role === 'admin' ? 'text-purple-300' : (Auth::user()->role === 'guru' ? 'text-gold-300' : 'text-green-300') }}">
                                    {{ Auth::user()->role }}
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                    class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 hover:bg-red-600 text-white text-xs font-semibold border border-white/15 transition-all"
                                    title="Keluar">
                                <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                                <span class="hidden sm:inline">Logout</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="flex items-center gap-2 px-4 py-1.5 rounded-xl bg-gold-400 text-forest-900 hover:bg-gold-300 text-sm font-bold shadow-sm transition-all">
                            <i class="fa-solid fa-right-to-bracket text-sm"></i>
                            <span>Login</span>
                        </a>
                    @endauth
                </div>

            </div>
        </div>
    </header>

    <!-- ========== MAIN ========== -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-7">

        {{-- Flash: success --}}
        @if(session('success'))
            <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-card">
                <i class="fa-solid fa-circle-check text-emerald-500 text-lg mt-0.5 shrink-0"></i>
                <p class="font-semibold text-sm">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Flash: error --}}
        @if(session('error'))
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 flex items-start gap-3 shadow-card">
                <i class="fa-solid fa-circle-exclamation text-red-500 text-lg mt-0.5 shrink-0"></i>
                <p class="font-semibold text-sm">{{ session('error') }}</p>
            </div>
        @endif

        {{-- Flash: import errors --}}
        @if(session('import_errors') && count(session('import_errors')) > 0)
            <div class="mb-5 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 shadow-card">
                <div class="flex items-center gap-2 font-bold mb-2 text-amber-800 text-sm">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Catatan Baris Excel yang Diabaikan:</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-1 text-amber-800 max-h-40 overflow-y-auto">
                    @foreach(session('import_errors') as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- ========== FOOTER (Sesuai izzuddin.sch.id) ========== -->
    <footer class="bg-white border-t border-slate-200 mt-12 pt-8 pb-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-8 border-b border-slate-100">
                <!-- Kolom 1: Profil -->
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-3">
                        <img src="{{ asset('images/logo-izzudin.png') }}" alt="Logo SIT Izzuddin Palembang" class="w-12 h-12 object-contain">
                        <div>
                            <h3 class="text-base font-black text-slate-800 tracking-tight">SIT IZZUDDIN PALEMBANG</h3>
                            <p class="text-xs text-forest-700 font-semibold">Yayasan Ma'had Izzuddin</p>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed max-w-md">
                        Lembaga Pendidikan Islam Terpadu pelopor di Sumatera Selatan yang mengintegrasikan kurikulum nasional dengan kurikulum keislaman, Al-Qur'an, dan sains teknologi.
                    </p>
                    <div class="mt-3 inline-block bg-forest-50 border border-forest-200 text-forest-800 text-[11px] font-bold px-3 py-1 rounded-full">
                        <i class="fa-solid fa-quote-left text-gold-500 mr-1"></i> Menjadi Keluarga Allah, Barisan Rasulullah
                    </div>
                </div>

                <!-- Kolom 2: Unit Pendidikan -->
                <div>
                    <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">Unit Pendidikan</h4>
                    <ul class="text-xs text-slate-500 space-y-1.5 font-medium">
                        <li><i class="fa-solid fa-angle-right text-forest-600 mr-1.5"></i> TK IT Izzuddin</li>
                        <li><i class="fa-solid fa-angle-right text-forest-600 mr-1.5"></i> SD IT Izzuddin</li>
                        <li><i class="fa-solid fa-angle-right text-forest-600 mr-1.5"></i> SMP IT Izzuddin</li>
                        <li><i class="fa-solid fa-angle-right text-forest-600 mr-1.5"></i> SMA IT Izzuddin</li>
                        <li><i class="fa-solid fa-angle-right text-forest-600 mr-1.5"></i> Asrama Tahfidz Al-Qur'an</li>
                    </ul>
                </div>

                <!-- Kolom 3: Kontak & Alamat -->
                <div>
                    <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">Alamat & Kontak</h4>
                    <ul class="text-xs text-slate-500 space-y-2">
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-location-dot text-forest-600 mt-0.5 shrink-0"></i>
                            <span>Jl. Demang Lebar Daun No. 268, Kec. Ilir Barat I, Kota Palembang, Sumatera Selatan (30137)</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-phone text-forest-600 shrink-0"></i>
                            <span>(0711) 442781 / 420411</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-globe text-forest-600 shrink-0"></i>
                            <a href="https://izzuddin.sch.id" target="_blank" rel="noopener noreferrer" class="text-forest-700 font-bold hover:underline">
                                www.izzuddin.sch.id
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} SIT Izzuddin Palembang — Yayasan Ma'had Izzuddin. All rights reserved.</p>
                <p class="text-[11px]">Sistem Informasi Prestasi &amp; Ketertiban Santri</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
