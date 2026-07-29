@extends('layouts.siswa')
@section('siswa')
    <div class="container mt-4">
        <h2>Edit Aspirasi</h2>
        <div class="card shadow-sm mt-3">
            <div class="card-body">
                <form action="{{ route('siswa.aspirasi.update', $aspirasi->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="kategori_id" class="form-select">
                            @foreach ($kategoris as $item)
                                <option value="{{ $item->id }}"
                                    {{ $aspirasi->kategori_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->ket_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $aspirasi->lokasi) }}">
                    </div>
                    <div class="mb-3">
                        <label>Keterangan</label>
                        <textarea name="ket" class="form-control" rows="5">{{ old('ket', $aspirasi->ket) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Update</button>
                </form>
            </div>
        </div>
    </div>
@endsection