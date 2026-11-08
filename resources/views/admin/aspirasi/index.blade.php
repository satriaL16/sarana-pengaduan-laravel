@extends('layouts.admin')

@section('title', 'Data Aspirasi')

@section('admin')

    <div class="card shadow">
        <div class="card-header">
            <h4>Data Aspirasi</h4>
        </div>

        <div class="card-body">

            {{-- Form Filter --}}
            <form method="GET" action="{{ route('admin.aspirasi.index') }}" class="row g-2 mb-3">

                <div class="col-md-2">
                    <select name="kategori_id" class="form-select">
                        <option value="">-- Semua Kategori --</option>
                        @foreach ($kategoris as $k)
                            <option value="{{ $k->id }}" {{ request('kategori_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->ket_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="siswa_id" class="form-select">
                        <option value="">-- Semua Siswa --</option>
                        @foreach ($siswas as $s)
                            <option value="{{ $s->id }}" {{ request('siswa_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->nis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">-- Semua Status --</option>
                        <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Proses" {{ request('status') == 'Proses' ? 'selected' : '' }}>Proses</option>
                        <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
                </div>

                <div class="col-md-2">
                    <input type="month" name="bulan" class="form-control" value="{{ request('bulan') }}">
                </div>

                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                    <a href="{{ route('admin.aspirasi.index') }}" class="btn btn-secondary">Reset</a>
                </div>

            </form>

            {{-- Tabel Data --}}
            <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle" style="min-width: 720px;">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Siswa</th>
                        <th>Nis</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aspirasis as $aspirasi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $aspirasi->created_at->format('d M Y') }}</td>
                            <td>{{ $aspirasi->siswa?->user?->username ?? '-' }}</td>
                            <td>{{ $aspirasi->siswa?->nis ?? '-' }}</td>
                            <td>{{ $aspirasi->kategori->ket_kategori }}</td>
                            <td class="text-nowrap">
                                <span class="badge bg-primary">{{ $aspirasi->aspirasi?->status ?? 'Menunggu' }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.aspirasi.show', $aspirasi->id) }}" class="btn btn-info btn-sm">
                                    Detail
                                </a>
                                <a href="{{ route('admin.aspirasi.edit', $aspirasi->id) }}" class="btn btn-warning btn-sm">
                                    Feedback
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data aspirasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>

        </div>
    </div>

@endsection
