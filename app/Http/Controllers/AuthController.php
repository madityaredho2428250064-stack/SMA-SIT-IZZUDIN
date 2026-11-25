<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login_id' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login_id.required' => 'Username / NIS / Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = $credentials['login_id'];
        $password = $credentials['password'];
        $remember = $request->boolean('remember');

        // Check if input is email, nis, or username
        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : (is_numeric($loginInput) ? 'nis' : 'username');

        // Try matched field first, fallback to username
        $attempts = [
            [$fieldType => $loginInput, 'password' => $password],
            ['username' => $loginInput, 'password' => $password],
            ['email' => $loginInput, 'password' => $password],
            ['nis' => $loginInput, 'password' => $password],
        ];

        foreach ($attempts as $attempt) {
            if (Auth::attempt($attempt, $remember)) {
                $request->session()->regenerate();
                $user = Auth::user();

                return $this->redirectBasedOnRole($user)
                    ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
            }
        }

        return back()->withInput($request->only('login_id', 'remember'))
            ->withErrors(['login_id' => 'Kredensial yang dimasukkan tidak cocok dengan data kami.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar (logout).');
    }

    protected function redirectBasedOnRole($user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'guru') {
            return redirect()->route('guru.dashboard');
        }

        return redirect()->route('siswa.dashboard');
    }
}
