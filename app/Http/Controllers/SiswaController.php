<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\InputAspirasi;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    // Menampilkan data siswa
    public function index()
    {
        $siswas = Siswa::with('user')
            ->orderBy('nis')
            ->get();

        return view('admin.siswa.index', compact('siswas'));
    }

    // Form tambah siswa
    public function create()
    {
        return view('admin.siswa.create');
    }

    // Simpan siswa
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|min:4|max:20|unique:users,username',
            'password' => 'required|min:6',
            'nis' => 'required|numeric|digits_between:5,20|unique:siswas,nis',
            'kelas' => 'required|max:10'
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',

            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',

            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah terdaftar.',

            'kelas.required' => 'Kelas wajib diisi.'
        ]);

        DB::transaction(function () use ($validated) {

            $user = User::create([
                'username' => $validated['username'],
                'password' => Hash::make($validated['password']),
                'role' => 'siswa'
            ]);

            Siswa::create([
                'user_id' => $user->id,
                'nis' => $validated['nis'],
                'kelas' => $validated['kelas']
            ]);
        });

        return redirect('/admin/siswa')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    // Form edit siswa
    public function edit($id)
    {
        $siswa = Siswa::with('user')->find($id);

        if (!$siswa) {
            return redirect('/admin/siswa')
                ->with('error', 'Data siswa tidak ditemukan.');
        }

        return view('admin.siswa.edit', compact('siswa'));
    }

    // Update siswa
    public function update(Request $request, $id)
    {
        $siswa = Siswa::with('user')->find($id);

        if (!$siswa) {
            return redirect('/admin/siswa')
                ->with('error', 'Data siswa tidak ditemukan.');
        }

        $validated = $request->validate([
            'username' => 'required|max:20|unique:users,username,' . $siswa->user->id,
            'nis' => 'required|numeric|unique:siswas,nis,' . $siswa->id,
            'kelas' => 'required|max:10'
        ]);

        $siswa->user->update([
            'username' => $validated['username']
        ]);

        $siswa->update([
            'nis' => $validated['nis'],
            'kelas' => $validated['kelas']
        ]);

        return redirect('/admin/siswa')
            ->with('success', 'Data siswa berhasil diubah.');
    }

    // Hapus siswa
    public function destroy($id)
    {
        $siswa = Siswa::with('user')->find($id);

        if (!$siswa) {
            return redirect('/admin/siswa')
                ->with('error', 'Data siswa tidak ditemukan.');
        }

        DB::transaction(function () use ($siswa) {
            $siswa->user->delete();
            $siswa->delete();
        });

        return redirect('/admin/siswa')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

 public function dashboard()
{
    $siswa = Siswa::where('user_id', auth()->id())->first();

    if (!$siswa) {
        return redirect()->back()->withErrors('Data siswa tidak ditemukan.');
    }

    $baseQuery = InputAspirasi::where('siswa_id', $siswa->id);

    $totalAspirasi = (clone $baseQuery)->count();

    $menunggu = (clone $baseQuery)->whereHas('aspirasi', function ($q) {
        $q->where('status', 'Menunggu');
    })->orWhereDoesntHave('aspirasi')->count(); 
    // orWhereDoesntHave jaga-jaga data lama yang belum punya baris Aspirasi (dianggap Menunggu)

    $selesai = (clone $baseQuery)->whereHas('aspirasi', function ($q) {
        $q->where('status', 'Selesai');
    })->count();

    $aspirasi = InputAspirasi::with(['kategori', 'aspirasi'])
        ->where('siswa_id', $siswa->id)
        ->latest()
        ->take(5)
        ->get();

    return view('siswa.dashboard', compact('totalAspirasi', 'menunggu', 'selesai', 'aspirasi'));
}
}
