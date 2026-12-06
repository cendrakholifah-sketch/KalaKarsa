<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('workspace');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('workspace'));
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    public function quickLogin(Request $request)
    {
        $role = $request->input('role', 'ketua');
        $emailMap = [
            'ketua' => 'ketua@tempoorg.test',
            'kadiv' => 'kadiv@tempoorg.test',
            'anggota' => 'anggota@tempoorg.test',
        ];

        $email = $emailMap[$role] ?? 'ketua@tempoorg.test';
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Akun demo belum tersedia. Jalankan seeder terlebih dahulu.']);
        }

        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('workspace');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('workspace');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6', 'confirmed'],
            'role' => ['required', 'in:ketua,kadiv,anggota'],
            'division' => ['required', 'string', 'max:80'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'division' => $data['division'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('workspace');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
