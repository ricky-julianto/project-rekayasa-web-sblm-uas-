@extends('layouts.app')
@section('title', 'Produk HOLLOW.MARCH')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/project.css') }}">
@endpush
@section('content')

<div class="catalogue-container">
    <div class="catalogue-heading">
        <h2>Koleksi HOLLOW.MARCH</h2>
        <p>Temukan gaya streetwear pilihanmu.</p>
    </div>
    <div class="row g-4">
        @forelse ($projects as $project)
            <div class="col-md-4">
                <div class="product-card">
                    <div class="product-image">
                        <img
                            src="{{ asset($project->gambar) }}"
                            alt="{{ $project->nama_produk }}">
                    </div>
                    <div class="product-info">
                        <h5>{{ $project->nama_produk }}</h5>
                        <p>
                            {{ Str::limit($project->deskripsi, 100) }}
                        </p>
                        <div class="product-price">
                            Rp {{ number_format((float) $project->harga, 0, ',', '.') }}
                        </div>
                        <a href="{{ route('project.show', $project->id) }}"
                           class="product-button">
                            Lihat Detail
                        </a>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p>Belum ada produk yang tersedia.</p>
            </div>
        @endforelse

    </div>

    <div class="catalogue-pagination">
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection