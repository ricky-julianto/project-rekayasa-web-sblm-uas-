
@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<div class="bg-dark text-white rounded-3 p-4 mb-4">
    <h2 class="fw-bold mb-2">Dashboard Admin</h2>
<h1 class="mb-0" style="font-size: 12px;">Selamat datang di panel Admin HOLLOW.MARCH.</h1>
</div>

<div class="row g-4">

    <div class="col-md-6 col-xl-6">
        <div class="card shadow-sm border-0 p-4">
            <h6 class="text-muted">Total Artikel</h6>
            <h2 class="fw-bold">{{ $totalArticle }}</h2>
        </div>
    </div>

    <div class="col-md-6 col-xl-6">
        <div class="card shadow-sm border-0 p-4">
            <h6 class="text-muted">Profil Perusahaan</h6>
            <h2 class="fw-bold">{{ $totalCompanyProfile }}</h2>
        </div>
    </div>

    <div class="col-md-6 col-xl-6">
        <div class="card shadow-sm border-0 p-4">
            <h6 class="text-muted">Total Produk</h6>
            <h2 class="fw-bold">{{ $totalProduct }}</h2>
        </div>
    </div>

    <div class="col-md-6 col-xl-6">
        <div class="card shadow-sm border-0 p-4">
            <h6 class="text-muted">Total Galeri</h6>
            <h2 class="fw-bold">{{ $totalGallery }}</h2>
        </div>
    </div>

</div>

@endsection
