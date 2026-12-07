@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/hollow-home.css') }}">
<section class="hm-home">
    <div class="hm-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 hm-hero-content">
                    <p class="hm-eyebrow">INDEPENDENT STREETWEAR</p>
                    <h1 class="hm-hero-title">
                        HOLLOW.<br>MARCH<span class="hm-registered"></span>
                    </h1>
                    <p class="hm-hero-description">
                        Kenakan identitasmu. Tunjukkan gayamu.
                         Streetwear yang tampil beda dari yang lain..</p>    
                </div>
                <div class="col-lg-4 hm-hero-image-wrapper">
                    <img src="{{ asset('images/poto home.jpg') }}"
                        alt="Hollow.March" class="hm-hero-image">
                </div>
            </div>
        </div>
    </div>

    <section class="hm-closing py-5">
        <div class="container text-center">
            <p class="hm-closing-description">
                Ekspresikan jati dirimu bersama Hollow.March.</p>    
            <a href="project" class="btn btn-outline-light mt-3 px-4 py-2">Lihat Produk </a>
            <a href="profile" class="btn btn-outline-light mt-3 px-4 py-2">Tentang Kami </a>
        </div>
    </section>
</section>
@endsection
