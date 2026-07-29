<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\InputAspirasi;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Dashboard Admin
    public function dashboard()
    {
        $totalAspirasi = Aspirasi::count();
        $menunggu = Aspirasi::where('status', 'Menunggu')->count();
        $proses = Aspirasi::where('status', 'Proses')->count();
        $selesai = Aspirasi::where('status', 'Selesai')->count();

        return view('admin.dashboard', compact(
            'totalAspirasi',
            'menunggu',
            'proses',
            'selesai'
        ));
    }

    // Menampilkan seluruh aspirasi
    public function index()
    {
        $aspirasis = InputAspirasi::with(['siswa', 'kategori'])->latest()->get();

        return view('admin.aspirasi.index', compact('aspirasis'));
    }

    // Detail aspirasi
    public function show($id)
    {
        $aspirasi = Aspirasi::with([
            'inputAspirasi.siswa',
            'inputAspirasi.kategori'
        ])->find($id);

        if (!$aspirasi) {
            return redirect('/admin/aspirasi')
                ->with('error', 'Data tidak ditemukan.');
        }

        return view('admin.aspirasi.show', compact('aspirasi'));
    }

    // Form feedback
    public function edit($id)
    {
        $aspirasi = Aspirasi::find($id);

        if (!$aspirasi) {
            return redirect('/admin/aspirasi')
                ->with('error', 'Data tidak ditemukan.');
        }

        return view('admin.aspirasi.feedback', compact('aspirasi'));
    }

    // Update status dan feedback
    public function update(Request $request, $id)
    {
        $aspirasi = Aspirasi::find($id);

        if (!$aspirasi) {
            return redirect('/admin/aspirasi')
                ->with('error', 'Data tidak ditemukan.');
        }

        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Proses,Selesai',
            'feedback' => 'required|string|max:255'
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',

            'feedback.required' => 'Feedback wajib diisi.',
            'feedback.max' => 'Feedback maksimal 255 karakter.'
        ]);

        $aspirasi->update($validated);

        return redirect('/admin/aspirasi')
            ->with('success', 'Status dan feedback berhasil diperbarui.');
    }
}
