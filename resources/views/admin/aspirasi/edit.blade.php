@extends('layouts.admin')

@section('title', 'Feedback Aspirasi')

@section('admin')

    <div class="card shadow">

        <div class="card-header">
            <h4>Feedback Aspirasi</h4>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Info aspirasi (read-only) --}}
            <div class="mb-4">
                <p><strong>Siswa:</strong> {{ $aspirasi->siswa?->nis ?? '-' }} ({{ $aspirasi->siswa?->kelas ?? '-' }})</p>
                <p><strong>Kategori:</strong> {{ $aspirasi->kategori?->ket_kategori ?? '-' }}</p>
                <p><strong>Lokasi:</strong> {{ $aspirasi->lokasi }}</p>
                <p><strong>Keterangan:</strong> {{ $aspirasi->ket }}</p>
                <p><strong>Tanggal:</strong> {{ $aspirasi->created_at->format('d M Y, H:i') }}</p>
            </div>

            {{-- Progres Perbaikan --}}
            <div class="mb-4">
                <strong>Progres Perbaikan Saat Ini</strong>

                @php
                    $steps = ['Menunggu', 'Proses', 'Selesai'];
                    $currentIndex = array_search($aspirasi->status, $steps);
                    $currentIndex = $currentIndex === false ? 0 : $currentIndex;
                @endphp

                <div class="d-flex justify-content-between position-relative mt-2">
                    @foreach ($steps as $index => $step)
                        <div class="text-center flex-fill">
                            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center
                            {{ $index <= $currentIndex ? 'bg-primary text-white' : 'bg-light text-muted border' }}"
                                style="width: 36px; height: 36px;">
                                {{ $index + 1 }}
                            </div>
                            <small
                                class="d-block mt-1 {{ $index <= $currentIndex ? 'fw-bold text-primary' : 'text-muted' }}">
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

            <hr>

            <form action="{{ route('admin.aspirasi.update', $aspirasi->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="Menunggu"
                            {{ old('status', $aspirasi->aspirasi?->status) == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Proses"
                            {{ old('status', $aspirasi->aspirasi?->status) == 'Proses' ? 'selected' : '' }}>Proses</option>
                        <option value="Selesai"
                            {{ old('status', $aspirasi->aspirasi?->status) == 'Selesai' ? 'selected' : '' }}>Selesai
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Feedback</label>
                    <textarea name="feedback" rows="5" class="form-control">{{ old('feedback', $aspirasi->aspirasi?->feedback) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>

                <a href="{{ route('admin.aspirasi.index') }}" class="btn btn-secondary">Kembali</a>

            </form>

        </div>

    </div>

@endsection
