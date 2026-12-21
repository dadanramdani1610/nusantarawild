<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Fmt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email dan password harus diisi!',
            'password.required' => 'Email dan password harus diisi!',
            'email.email' => 'Format email tidak valid!',
        ]);

        if (Auth::attempt($kredensial, $request->boolean('ingat_saya'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'))
                ->with('sukses', 'Login berhasil! Selamat datang, ' . Auth::user()->nama . '!');
        }

        return back()->withErrors(['email' => 'Email atau password salah!'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register', ['provinsi' => Fmt::provinsi()]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'no_hp' => ['required', 'regex:/^[0-9]{10,13}$/'],
            'provinsi' => ['required', Rule::in(Fmt::provinsi())],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'setuju' => ['accepted'],
        ], [
            'nama.min' => 'Nama minimal 3 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar!',
            'no_hp.regex' => 'Nomor telepon harus 10-13 digit angka.',
            'provinsi.required' => 'Pilih provinsi asal Anda.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'setuju.accepted' => 'Anda harus menyetujui syarat dan ketentuan.',
        ]);

        // role selalu 'user' — admin hanya bisa dibuat lewat panel admin / database
        $user = User::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'],
            'provinsi' => $data['provinsi'],
            'password' => $data['password'],
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('sukses', 'Registrasi berhasil! Selamat datang di NusantaraWild.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('sukses', 'Anda telah keluar.');
    }
}
