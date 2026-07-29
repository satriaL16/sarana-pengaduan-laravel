@extends('layouts.admin')
@section('title', 'Feedback Aspirasi')
@section('admin')

    <div class="card shadow">
        <div class="card-header">
            <h4>Feedback Aspirasi</h4>
        </div>
        <div class="card-body">
            <form action="/admin/aspirasi/{{ $aspirasi->id }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="Menunggu" {{ old('status', $aspirasi->status) == 'Menunggu' ? 'selected' : '' }}>
                            Menunggu</option>
                        <option value="Proses" {{ old('status', $aspirasi->status) == 'Proses' ? 'selected' : '' }}>Proses
                        </option>
                        <option value="Selesai" {{ old('status', $aspirasi->status) == 'Selesai' ? 'selected' : '' }}>
                            Selesai</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Feedback</label>
                    <textarea name="feedback" rows="5" class="form-control">{{ old('feedback', $aspirasi->feedback) }}</textarea>
                </div>
                <button class="btn btn-primary">
                    Simpan
                </button>
                <a href="/admin/aspirasi" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
@endsection
