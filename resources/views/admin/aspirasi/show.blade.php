@extends('layouts.admin')

@section('title', 'Detail Aspirasi')

@section('admin')

    <div class="card shadow">

        <div class="card-header">

            <h4>Detail Aspirasi</h4>

        </div>

        <div class="card-body">

            <p><strong>NIS Siswa:</strong> {{ $aspirasi->siswa?->nis ?? 'Data siswa telah dihapus' }}</p>
            <p><strong>Kelas:</strong> {{ $aspirasi->siswa?->kelas ?? '-' }}</p>
            <p><strong>Kategori:</strong> {{ $aspirasi->kategori?->ket_kategori ?? 'Kategori dihapus' }}</p>
            <p><strong>Lokasi:</strong> {{ $aspirasi->lokasi }}</p>
            @if ($aspirasi->foto_path)
                <p><strong>Foto Lokasi Kejadian:</strong></p>
                <img src="{{ asset('storage/' . $aspirasi->foto_path) }}" alt="Foto lokasi kejadian"
                    class="img-fluid rounded mb-3" style="max-width: 480px;">
            @endif
            @if ($aspirasi->aspirasi?->foto_proses_path)
                <p><strong>Foto Bukti Proses:</strong></p>
                <img src="{{ asset('storage/' . $aspirasi->aspirasi->foto_proses_path) }}" alt="Foto bukti proses"
                    class="img-fluid rounded mb-3" style="max-width: 480px;">
            @endif
            @if ($aspirasi->aspirasi?->foto_selesai_path)
                <p><strong>Foto Bukti Selesai:</strong></p>
                <img src="{{ asset('storage/' . $aspirasi->aspirasi->foto_selesai_path) }}" alt="Foto bukti selesai"
                    class="img-fluid rounded mb-3" style="max-width: 480px;">
            @endif

            <p><b>Keterangan :</b></p>

            <div class="border rounded p-3">

                {{ $aspirasi->ket ?? 'Ket telah dihapus' }}

            </div>

            <br>

            <a href="/admin/aspirasi" class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </div>

@endsection
