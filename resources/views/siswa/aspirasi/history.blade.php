@extends('layouts.siswa')

@section('siswa')
    <div class="container mt-4">

        <h2>Riwayat Aspirasi</h2>

        <div class="card shadow-sm mt-3">
            <div class="card-body">
                <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($aspirasi as $item)
                            @php
                                $status = $item->aspirasi?->status ?? 'Menunggu';
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if ($status == 'Selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @elseif($status == 'Proses')
                                        <span class="badge bg-warning text-dark">Proses</span>
                                    @else
                                        <span class="badge bg-secondary">Menunggu</span>
                                    @endif
                                </td>
                                <td>{{ $item->created_at->format('d-m-Y') }}</td>
                                <td>
                                    <a href="{{ route('siswa.aspirasi.show', $item->id) }}" class="btn btn-sm btn-info">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada riwayat aspirasi</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>

    </div>
@endsection
