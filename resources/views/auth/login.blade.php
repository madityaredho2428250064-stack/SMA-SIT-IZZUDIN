@extends('layouts.app')

@section('title', 'Masuk Akun')

@section('content')
<div class="max-w-md mx-auto my-4">

    <div class="bg-white rounded-2xl border border-slate-200 shadow-card overflow-hidden">

        {{-- ── Top bar green brand strip ── --}}
        <div class="h-1.5" style="background: linear-gradient(90deg, #14532d, #15803d, #facc15, #15803d, #14532d);"></div>

        <div class="p-8">
            {{-- Logo + Title --}}
            <div class="text-center mb-7">
                <div class="w-20 h-20 mx-auto mb-3 flex items-center justify-center p-2 rounded-2xl bg-slate-50 border border-slate-100 shadow-inner">
                    <img src="{{ asset('images/logo-izzudin.png') }}" alt="Logo SIT Izzuddin Palembang" class="w-full h-full object-contain drop-shadow">
                </div>
                <h2 class="text-xl font-black text-slate-800 tracking-tight">SIT IZZUDDIN PALEMBANG</h2>
                <p class="text-xs text-forest-700 font-bold mt-0.5">Yayasan Ma'had Izzuddin</p>
                <p class="text-[11px] text-slate-400 mt-1">Portal Poin: Admin, Dewan Asatidz/Guru, Santri</p>
            </div>

            {{-- Form --}}
            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                {{-- Username --}}
                <div>
                    <label for="login_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Username / NIS / Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                            <i class="fa-solid fa-user text-slate-400 text-sm"></i>
                        </div>
                        <input
                            type="text"
                            name="login_id"
                            id="login_id"
                            value="{{ old('login_id') }}"
                            placeholder="Contoh: admin, guru1, atau 20260101"
                            class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 border {{ $errors->has('login_id') ? 'border-red-400 ring-2 ring-red-100' : 'border-slate-300' }} rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:outline-none transition-all"
                            required autofocus
                        >
                    </div>
                    @error('login_id')
                        <p class="text-xs text-red-600 mt-1 flex items-center gap-1">
                            <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                            <i class="fa-solid fa-lock text-slate-400 text-sm"></i>
                        </div>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Masukkan password"
                            class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 border {{ $errors->has('password') ? 'border-red-400 ring-2 ring-red-100' : 'border-slate-300' }} rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:outline-none transition-all"
                            required
                        >
                    </div>
                    @error('password')
                        <p class="text-xs text-red-600 mt-1 flex items-center gap-1">
                            <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Remember + hint --}}
                <div class="flex items-center justify-between text-xs text-slate-600">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-green-600 focus:ring-green-500">
                        <span>Ingat Saya</span>
                    </label>
                    <span class="text-slate-400">Default: <code class="font-bold text-green-700 bg-green-50 px-1 rounded">password</code></span>
                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full py-3 px-4 rounded-xl text-white font-bold text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2"
                    style="background: linear-gradient(135deg, #14532d 0%, #15803d 100%);"
                >
                    <i class="fa-solid fa-right-to-bracket"></i>
                    <span>Masuk Sekarang</span>
                </button>
            </form>

            {{-- Demo accounts --}}
            <div class="mt-6 pt-5 border-t border-slate-100">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-3 text-center">
                    Pilih Akun Demo:
                </p>
                <div class="grid grid-cols-3 gap-2">
                    <button
                        type="button"
                        onclick="setDemo('admin', 'password')"
                        class="p-2.5 rounded-xl bg-purple-50 hover:bg-purple-100 border border-purple-200 text-center transition-all group"
                    >
                        <i class="fa-solid fa-screwdriver-wrench text-purple-500 text-sm mb-1 block"></i>
                        <span class="block text-xs font-bold text-purple-900">Admin</span>
                        <span class="text-[10px] text-purple-600">admin</span>
                    </button>
                    <button
                        type="button"
                        onclick="setDemo('guru1', 'password')"
                        class="p-2.5 rounded-xl bg-yellow-50 hover:bg-yellow-100 border border-yellow-200 text-center transition-all group"
                    >
                        <i class="fa-solid fa-chalkboard-user text-yellow-600 text-sm mb-1 block"></i>
                        <span class="block text-xs font-bold text-yellow-900">Guru</span>
                        <span class="text-[10px] text-yellow-700">guru1</span>
                    </button>
                    <button
                        type="button"
                        onclick="setDemo('20260101', 'password')"
                        class="p-2.5 rounded-xl bg-green-50 hover:bg-green-100 border border-green-200 text-center transition-all group"
                    >
                        <i class="fa-solid fa-graduation-cap text-green-600 text-sm mb-1 block"></i>
                        <span class="block text-xs font-bold text-green-900">Siswa</span>
                        <span class="text-[10px] text-green-700">20260101</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function setDemo(username, password) {
        document.getElementById('login_id').value = username;
        document.getElementById('password').value = password;
    }
</script>
@endpush
