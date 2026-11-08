<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\InputAspirasi;
use App\Models\Kategori;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class InputAspirasiController extends Controller
{
    // ================= SISWA =================

    public function index()
    {
        $siswa = Siswa::where('user_id', auth()->id())->first();

        if (!$siswa) {
            return redirect()->back()->withErrors('Data siswa tidak ditemukan.');
        }

        $aspirasis = InputAspirasi::with(['kategori', 'aspirasi'])
            ->where('siswa_id', $siswa->id)
            ->latest()
            ->get();

        return view('siswa.aspirasi.index', compact('aspirasis'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('ket_kategori', 'asc')->get();
        return view('siswa.aspirasi.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'lokasi' => 'required|string|max:50',
            'ket' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak ditemukan.',
            'lokasi.required' => 'Lokasi wajib diisi.',
            'ket.required' => 'Keterangan wajib diisi.',
        ]);

        $siswa = Siswa::where('user_id', Auth::id())->first();

        if (!$siswa) {
            return redirect()->back()->withErrors('Data siswa tidak ditemukan. Hubungi admin untuk melengkapi data siswa Anda.');
        }

        $fotoPath = $request->file('foto')?->store('aspirasi', 'public');

        if ($request->hasFile('foto') && $fotoPath === false) {
            throw new RuntimeException('Foto lokasi gagal disimpan.');
        }

        $laporan = InputAspirasi::create([
            'siswa_id' => $siswa->id,
            'kategori_id' => $validated['kategori_id'],
            'lokasi' => $validated['lokasi'],
            'ket' => $validated['ket'],
            'foto_path' => $fotoPath,
        ]);

        // Otomatis buat baris tracking status di tabel aspirasis
        Aspirasi::create([
            'input_aspirasi_id' => $laporan->id,
            'kategori_id' => $validated['kategori_id'],
            'status' => 'Menunggu',
        ]);

        return redirect()->route('siswa.aspirasi.index')
            ->with('success', 'Aspirasi berhasil dikirim.');
    }

    public function show($id)
    {
        $siswa = Siswa::where('user_id', Auth::id())->first();

        if (!$siswa) {
            return redirect()->back()->withErrors('Data siswa tidak ditemukan.');
        }

        $aspirasi = InputAspirasi::with(['kategori', 'aspirasi'])
            ->where('id', $id)
            ->where('siswa_id', $siswa->id)
            ->firstOrFail();

        return view('siswa.aspirasi.show', compact('aspirasi'));
    }

    public function edit($id)
    {
        $siswa = Siswa::where('user_id', Auth::id())->first();

        if (!$siswa) {
            return redirect()->back()->withErrors('Data siswa tidak ditemukan.');
        }

        $aspirasi = InputAspirasi::where('id', $id)
            ->where('siswa_id', $siswa->id)
            ->first();

        if (!$aspirasi) {
            return redirect('/siswa/aspirasi')->with('error', 'Data tidak ditemukan.');
        }

        $kategoris = Kategori::orderBy('ket_kategori')->get();

        return view('siswa.aspirasi.edit', compact('aspirasi', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::where('user_id', Auth::id())->first();

        if (!$siswa) {
            return redirect()->back()->withErrors('Data siswa tidak ditemukan.');
        }

        $aspirasi = InputAspirasi::where('id', $id)
            ->where('siswa_id', $siswa->id)
            ->first();

        if (!$aspirasi) {
            return redirect('/siswa/aspirasi')->with('error', 'Data tidak ditemukan.');
        }

        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'lokasi' => 'required|max:50',
            'ket' => 'required|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $fotoPath = $request->file('foto')?->store('aspirasi', 'public');

        if ($request->hasFile('foto') && $fotoPath === false) {
            throw new RuntimeException('Foto lokasi gagal disimpan.');
        }

        $fotoLama = $aspirasi->foto_path;

        if ($fotoPath) {
            $validated['foto_path'] = $fotoPath;
        }

        $aspirasi->update($validated);

        if ($fotoPath && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        // Sinkronkan kategori_id di tabel aspirasis juga, kalau kategori diganti
        if ($aspirasi->aspirasi) {
            $aspirasi->aspirasi->update(['kategori_id' => $validated['kategori_id']]);
        }

        return redirect('/siswa/aspirasi')
            ->with('success', 'Aspirasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $siswa = Siswa::where('user_id', Auth::id())->first();

        if (!$siswa) {
            return redirect()->back()->withErrors('Data siswa tidak ditemukan.');
        }

        $aspirasi = InputAspirasi::where('id', $id)
            ->where('siswa_id', $siswa->id)
            ->first();

        if (!$aspirasi) {
            return redirect('/siswa/aspirasi')->with('error', 'Data tidak ditemukan.');
        }

        $fotoPath = $aspirasi->foto_path;
        $fotoProsesPath = $aspirasi->aspirasi?->foto_proses_path;
        $fotoSelesaiPath = $aspirasi->aspirasi?->foto_selesai_path;
        $aspirasi->delete(); // aspirasi terkait ikut terhapus (cascadeOnDelete di migration)

        foreach ([$fotoPath, $fotoProsesPath, $fotoSelesaiPath] as $path) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        }

        return redirect('/siswa/aspirasi')
            ->with('success', 'Aspirasi berhasil dihapus.');
    }

    public function history()
    {
        $user = auth()->user();
        $siswa = $user->siswa;

        if (!$siswa) {
            return redirect()->back()->withErrors('Data siswa tidak ditemukan.');
        }

        $aspirasi = InputAspirasi::with(['kategori', 'aspirasi'])
            ->where('siswa_id', $siswa->id)
            ->latest()
            ->get();

        return view('siswa.aspirasi.history', compact('aspirasi'));
    }

    // ================= ADMIN =================

    public function adminIndex(Request $request)
    {
        $query = InputAspirasi::with(['siswa.user', 'kategori', 'aspirasi']);

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        if ($request->filled('status')) {
            $query->whereHas('aspirasi', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('created_at', date('m', strtotime($request->bulan)))
                  ->whereYear('created_at', date('Y', strtotime($request->bulan)));
        }

        $aspirasis = $query->latest()->get();

        $kategoris = Kategori::orderBy('ket_kategori')->get();
        $siswas = Siswa::orderBy('nis')->get();

        return view('admin.aspirasi.index', compact('aspirasis', 'kategoris', 'siswas'));
    }

    public function adminShow($id)
    {
        $aspirasi = InputAspirasi::with(['siswa', 'kategori', 'aspirasi'])->findOrFail($id);
        return view('admin.aspirasi.show', compact('aspirasi'));
    }

    public function adminEdit($id)
    {
        $aspirasi = InputAspirasi::with(['siswa', 'kategori', 'aspirasi'])->findOrFail($id);
        return view('admin.aspirasi.edit', compact('aspirasi'));
    }

    public function adminUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Proses,Selesai',
            'feedback' => 'nullable|string|max:500',
            'foto_bukti' => 'nullable|prohibited_unless:status,Proses,Selesai|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $laporan = InputAspirasi::findOrFail($id);

        $aspirasiTracking = $laporan->aspirasi;
        $fotoField = $validated['status'] === 'Proses' ? 'foto_proses_path' : 'foto_selesai_path';
        $fotoLama = null;

        if ($request->hasFile('foto_bukti')) {
            $fotoPath = $request->file('foto_bukti')->store('aspirasi', 'public');

            if ($fotoPath === false) {
                throw new RuntimeException('Foto bukti gagal disimpan.');
            }

            $fotoLama = $aspirasiTracking?->{$fotoField};
            $validated[$fotoField] = $fotoPath;
        }

        // Update kalau baris aspirasi sudah ada, atau buat baru kalau belum (jaga-jaga data lama)
        if ($aspirasiTracking) {
            $aspirasiTracking->update($validated);
        } else {
            Aspirasi::create(array_merge($validated, [
                'input_aspirasi_id' => $laporan->id,
                'kategori_id' => $laporan->kategori_id,
            ]));
        }

        if ($fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('admin.aspirasi.index')
            ->with('success', 'Feedback berhasil disimpan.');
    }
}