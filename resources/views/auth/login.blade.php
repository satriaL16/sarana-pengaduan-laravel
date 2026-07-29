@extends('layouts.app')

@section('title', 'Login')

@section('content')

    <div class="container">

        <div class="row justify-content-center align-items-center vh-100">

            <div class="col-md-5">

                <div class="card shadow">

                    <div class="card-header bg-primary text-white text-center">

                        <h3>LOGIN</h3>
                        <small>Aplikasi Pengaduan Sarana Sekolah</small>

                    </div>

                    <div class="card-body">

                        {{-- Flash Message --}}
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form action="{{ route('authenticate') }}" method="POST">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label">
                                    Username
                                </label>

                                <input type="text" name="username"
                                    class="form-control @error('username') is-invalid @enderror"
                                    value="{{ old('username') }}" placeholder="Masukkan Username">

                                @error('username')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Password
                                </label>

                                <input type="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Masukkan Password">

                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="d-grid">

                                <button class="btn btn-primary">

                                    Login

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

                <div class="text-center mt-3">

                    <small>
                        © {{ date('Y') }} Aplikasi Pengaduan Sarana Sekolah
                    </small>

                </div>

            </div>

        </div>

    </div>

@endsection
