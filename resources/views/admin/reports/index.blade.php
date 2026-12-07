
@extends('layouts.admin')

@section('title', 'Laporan Data')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Laporan Data</h2>
    <p class="text-muted">Pilih jenis data yang ingin diunduh dalam format PDF.</p>
</div>

<div class="row g-4">

    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 p-4 h-100">
            <h5>Artikel</h5>
            <p class="text-muted">Laporan data artikel dan berita.</p>
            <a href="{{ route('reports.articles.download') }}"
               class="btn btn-dark mt-auto">
                Unduh PDF
            </a>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 p-4 h-100">
            <h5>Profil Perusahaan</h5>
            <p class="text-muted">Laporan profil perusahaan.</p>
            <button class="btn btn-secondary mt-auto" disabled>
                Segera tersedia
            </button>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 p-4 h-100">
            <h5>Produk</h5>
            <p class="text-muted">Laporan data produk dan layanan.</p>
            <button class="btn btn-secondary mt-auto" disabled>
                Segera tersedia
            </button>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 p-4 h-100">
            <h5>Galeri</h5>
            <p class="text-muted">Laporan data galeri.</p>
            <button class="btn btn-secondary mt-auto" disabled>
                Segera tersedia
            </button>
        </div>
    </div>

</div>
@endsection
