@extends('layouts.app')
@section('title', 'Detail Produk - ' . $project->nama_produk)
@section('content')

<div class="container mt-5">
    <div class="mb-4">
        <a href="{{ route('project.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="row justify-content-center g-4">
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <img src="{{ $project->gambar ? (str_starts_with($project->gambar, 'images/') ? asset($project->gambar)
                : asset('storage/' . $project->gambar)) : asset('images/default.jpg') }}"
                alt="{{ $project->nama_produk }}" class="img-fluid w-100"
                style="min-height: 300px; max-height: 600px; object-fit: cover;">
            </div>
        </div>

        <div class="col-md-5">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <span class="badge bg-success">{{ $project->status }}</span>
                    <h3 class="card-title mt-3">{{ $project->nama_produk }}</h3>
                    <h4 class="fw-bold mt-3">Rp {{ number_format((float) $project->harga, 0, ',', '.') }}</h4>
                    <hr>
                    <h6 class="fw-bold">Deskripsi Produk</h6>
                    <p class="card-text">{{ $project->deskripsi ?: 'Belum ada deskripsi produk.' }}</p>
                    <hr>
                    <p>
                        <strong>Kategori:</strong>
                        {{ $project->kategori ?: '-' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
