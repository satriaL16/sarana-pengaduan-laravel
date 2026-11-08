@extends('layouts.admin')

@section('title', 'Data Kategori')

@section('admin')

<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3">

    <h3>Data Kategori</h3>

    <a href="/admin/kategori/create" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Kategori
    </a>

</div>

<div class="card shadow">

    <div class="card-body">

        <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">

            <thead class="table-dark">

                <tr>

                    <th width="70">No</th>

                    <th>Kategori</th>

                    <th width="180">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse ($kategoris as $kategori)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $kategori->ket_kategori }}</td>

                    <td>

                        <a href="/admin/kategori/{{ $kategori->id }}/edit"
                            class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <form action="/admin/kategori/{{ $kategori->id }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus kategori ini?')">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="3" class="text-center">

                        Data kategori belum tersedia.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>
        </div>

    </div>

</div>

@endsection