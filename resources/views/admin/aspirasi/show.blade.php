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
