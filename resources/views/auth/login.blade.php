@extends('layouts.app')

@section('title', 'Login Admin - HOLLOW.MARCH')

@section('content')

<div class="container d-flex justify-content-center align-items-center"
     style="min-height: 80vh;">

    <div class="card shadow p-4" style="width: 400px;">

        <div class="text-center mb-4">
            <h3 class="fw-bold">HOLLOW.MARCH</h3>
            <p class="text-muted">Admin Login</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email') }}"
                       placeholder="Masukkan email"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Masukkan password"
                       required>
            </div>

            <button type="submit" class="btn btn-dark w-100">
                Login
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ url('/') }}" class="text-decoration-none">
                Kembali ke Website
            </a>
        </div>

    </div>
</div>

@endsection
