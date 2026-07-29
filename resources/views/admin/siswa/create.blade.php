@extends('layouts.admin')

@section('title','Tambah Siswa')

@section('admin')

<div class="card shadow">

    <div class="card-header">

        <h4>Tambah Siswa</h4>

    </div>

    <div class="card-body">

        <form action="/admin/siswa" method="POST">

            @csrf

            <div class="mb-3">

                <label>Username</label>

                <input type="text"
                    name="username"
                    class="form-control"
                    value="{{ old('username') }}">

            </div>

            <div class="mb-3">

                <label>Password</label>

                <input type="password"
                    name="password"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>NIS</label>

                <input type="text"
                    name="nis"
                    class="form-control"
                    value="{{ old('nis') }}">

            </div>

            <div class="mb-3">

                <label>Kelas</label>

                <input type="text"
                    name="kelas"
                    class="form-control"
                    value="{{ old('kelas') }}">

            </div>

            <button class="btn btn-primary">

                Simpan

            </button>

            <a href="/admin/siswa" class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection