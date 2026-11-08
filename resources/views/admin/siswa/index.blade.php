@extends('layouts.admin')

@section('title', 'Data Siswa')

@section('admin')

<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3">

    <h3>Data Siswa</h3>

    <a href="/admin/siswa/create" class="btn btn-primary">
        Tambah Siswa
    </a>

</div>

<div class="card shadow">

    <div class="card-body">

        <div class="table-responsive">
        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>

                    <th>No</th>
                    <th>Username</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th width="170">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($siswas as $siswa)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $siswa->user->username }}</td>

                    <td>{{ $siswa->nis }}</td>

                    <td>{{ $siswa->kelas }}</td>

                    <td>

                        <a href="/admin/siswa/{{ $siswa->id }}/edit"
                            class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <form
                            action="/admin/siswa/{{ $siswa->id }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Yakin?')"
                                class="btn btn-danger btn-sm">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5" class="text-center">

                        Tidak ada data.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>
        </div>

    </div>

</div>

@endsection