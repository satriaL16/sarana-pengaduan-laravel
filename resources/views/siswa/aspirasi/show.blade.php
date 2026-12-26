@extends('layouts.siswa')
@section('siswa')
    <div class="container mt-4">
        <h2>Detail Aspirasi</h2>

        <div class="card shadow-sm mt-3">
            <div class="card-body">
                <p><strong>Kategori:</strong> {{ $aspirasi->kategori?->ket_kategori ?? '-' }}</p>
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
                <p><strong>Keterangan:</strong> {{ $aspirasi->ket }}</p>
                <p><strong>Tanggal Diajukan:</strong> {{ $aspirasi->created_at->format('d M Y, H:i') }}</p>
                <p><strong>Feedback Admin:</strong> {{ $aspirasi->aspirasi?->feedback ?? 'Belum ada feedback.' }}</p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-primary">
                        {{ $aspirasi->aspirasi?->status ?? 'Menunggu' }}
                    </span>
                </p>
            </div>
        </div>

        <div class="card shadow-sm mt-3">
            <div class="card-header">
                <strong>Progres Perbaikan</strong>
            </div>
            <div class="card-body">
                @php
                    $steps = ['Menunggu', 'Proses', 'Selesai'];
                    $currentIndex = array_search($aspirasi->aspirasi?->status ?? 'Menunggu', $steps);
                    $currentIndex = $currentIndex === false ? 0 : $currentIndex;
                @endphp

                <div class="d-flex justify-content-between position-relative">
                    @foreach ($steps as $index => $step)
                        <div class="text-center flex-fill">
                            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center
                            {{ $index <= $currentIndex ? 'bg-primary text-white' : 'bg-light text-muted border' }}"
                                style="width: 40px; height: 40px;">
                                {{ $index + 1 }}
                            </div>
                            <small
                                class="d-block mt-2 {{ $index <= $currentIndex ? 'fw-bold text-primary' : 'text-muted' }}">
                                {{ $step }}
                            </small>
                        </div>
                    @endforeach
                </div>

                <div class="progress mt-2" style="height: 4px;">
                    <div class="progress-bar bg-primary" style="width: {{ ($currentIndex / (count($steps) - 1)) * 100 }}%">
                    </div>
                </div>
            </div>
        </div>

        <a href="{{ route('siswa.aspirasi.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </div>
@endsection
