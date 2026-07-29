@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('admin')

<div class="row">

    <div class="col-md-3 mb-3">

        <div class="card text-bg-primary shadow">

            <div class="card-body">

                <h5>Total Aspirasi</h5>

                <h2>{{ $totalAspirasi }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3 mb-3">

        <div class="card text-bg-warning shadow">

            <div class="card-body">

                <h5>Menunggu</h5>

                <h2>{{ $menunggu }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3 mb-3">

        <div class="card text-bg-info shadow">

            <div class="card-body">

                <h5>Diproses</h5>

                <h2>{{ $proses }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3 mb-3">

        <div class="card text-bg-success shadow">

            <div class="card-body">

                <h5>Selesai</h5>

                <h2>{{ $selesai }}</h2>

            </div>

        </div>

    </div>

</div>

<div class="card shadow mt-3">

    <div class="card-header">

        <h5>Selamat Datang Admin</h5>

    </div>

    <div class="card-body">

        <p>
            Selamat datang di Aplikasi Pengaduan Sarana Sekolah.
        </p>

        <p>
            Gunakan menu di atas untuk mengelola data siswa,
            kategori, serta aspirasi yang dikirim oleh siswa.
        </p>

    </div>

</div>

@endsection