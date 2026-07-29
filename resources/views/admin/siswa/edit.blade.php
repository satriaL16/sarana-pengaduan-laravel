@extends('layouts.admin')

@section('title','Edit Siswa')

@section('admin')

<div class="card shadow">

    <div class="card-header">

        <h4>Edit Siswa</h4>

    </div>

    <div class="card-body">

        <form action="/admin/siswa/{{ $siswa->id }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Username</label>

                <input
                    type="text"
                    name="username"
                    class="form-control"
                    value="{{ old('username',$siswa->user->username) }}">

            </div>

            <div class="mb-3">

                <label>NIS</label>

                <input
                    type="text"
                    name="nis"
                    class="form-control"
                    value="{{ old('nis',$siswa->nis) }}">

            </div>

            <div class="mb-3">

                <label>Kelas</label>

                <input
                    type="text"
                    name="kelas"
                    class="form-control"
                    value="{{ old('kelas',$siswa->kelas) }}">

            </div>

            <button class="btn btn-primary">

                Update

            </button>

            <a href="/admin/siswa" class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection