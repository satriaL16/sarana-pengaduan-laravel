@extends('layouts.siswa')

@section('siswa')
<div class="container mt-4">

    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3">
        <h2>Aspirasi Saya</h2>
        <a href="{{ route('siswa.aspirasi.create') }}" class="btn btn-primary align-self-start align-self-sm-auto">
            + Buat Aspirasi
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($aspirasis as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->kategori?->ket_kategori ?? '-' }}</td>
                            <td>
                                @php
                                    $status = $item->aspirasi?->status ?? 'Menunggu';
                                @endphp
                                @if ($status == 'Selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @elseif($status == 'Proses')
                                    <span class="badge bg-warning">Proses</span>
                                @else
                                    <span class="badge bg-secondary">Menunggu</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('siswa.aspirasi.show', $item->id) }}" class="btn btn-sm btn-info">
                                    Detail
                                </a>
                                <a href="{{ route('siswa.aspirasi.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                            </td>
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
</div>
@endsection