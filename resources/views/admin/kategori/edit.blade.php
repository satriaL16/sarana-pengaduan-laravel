@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('admin')

<div class="card shadow">

    <div class="card-header">

        <h4>Edit Kategori</h4>

    </div>

    <div class="card-body">

        <form action="/admin/kategori/{{ $kategori->id }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label class="form-label">

                    Nama Kategori

                </label>

                <input
                    type="text"
                    name="ket_kategori"
                    value="{{ old('ket_kategori', $kategori->ket_kategori) }}"
                    class="form-control @error('ket_kategori') is-invalid @enderror">

                @error('ket_kategori')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                @enderror

            </div>

            <button class="btn btn-primary">

                Update

            </button>

            <a href="/admin/kategori"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection