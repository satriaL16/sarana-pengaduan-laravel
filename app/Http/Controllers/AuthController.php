<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function login()
    {
        if (Auth::check()) {

            if (Auth::user()->role == 'admin') {
                return redirect('/admin/dashboard');
            }

            return redirect('/siswa/dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses login.
     */
    public function authenticate(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.'
        ]);

        // Cek login
        if (Auth::attempt($validated)) {

            $request->session()->regenerate();

            if (Auth::user()->role == 'admin') {

                return redirect('/admin/dashboard')
                    ->with('success', 'Selamat datang Admin.');

            } elseif (Auth::user()->role == 'siswa') {

                return redirect('/siswa/dashboard')
                    ->with('success', 'Selamat datang.');

            }

            Auth::logout();

            return back()->with('error', 'Role tidak dikenali.');
        }

        return back()
            ->withInput()
            ->with('error', 'Username atau Password salah.');
    }

    /**
     * Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Berhasil logout.');
    }
}