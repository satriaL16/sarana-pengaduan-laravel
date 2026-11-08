@extends('layouts.siswa')

@section('siswa')
    <div class="container mt-4">

        <h2 class="mb-4">Dashboard Siswa</h2>

        <div class="row text-center">
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Total Aspirasi</h6>
                        <h2 class="fw-bold">{{ $totalAspirasi }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Menunggu</h6>
                        <h2 class="fw-bold text-warning">{{ $menunggu }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Selesai</h6>
                        <h2 class="fw-bold text-success">{{ $selesai }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('siswa.aspirasi.index') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Buat Aspirasi Mu sekarang!
            </a>
        </div>

        <div class="mt-5">
            <h4>Aspirasi Terbaru</h4>
            <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aspirasi as $item)
                        @php
                            $status = $item->aspirasi?->status ?? 'Menunggu';
                        @endphp
                        <tr>
                            <td>{{ $item->kategori?->ket_kategori ?? '-' }}</td>
                            <td>{{ Str::limit($item->ket, 40) }}</td>
                            <td>
                                @if ($status == 'Menunggu')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif($status == 'Proses')
                                    <span class="badge bg-info text-dark">Proses</span>
                                @elseif($status == 'Selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-secondary">{{ $status }}</span>
                                @endif
                            </td>
                            <td>{{ $item->created_at->format('d-m-Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada aspirasi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>

    </div>
@endsection
