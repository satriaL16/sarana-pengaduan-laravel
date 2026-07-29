@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('admin')

<div class="card shadow">

    <div class="card-header">

        <h4>Tambah Kategori</h4>

    </div>

    <div class="card-body">

        <form action="/admin/kategori" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">

                    Nama Kategori

                </label>

                <input
                    type="text"
                    name="ket_kategori"
                    value="{{ old('ket_kategori') }}"
                    class="form-control @error('ket_kategori') is-invalid @enderror">

                @error('ket_kategori')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                @enderror

            </div>

            <button class="btn btn-primary">

                Simpan

            </button>

            <a href="/admin/kategori"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection