@extends('layouts.admin')

@section('title', 'Tambah Artikel')

@section('content')

<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Tambah Artikel</h2>
        <p class="text-muted">Masukkan informasi artikel baru.</p>
    </div>

    <div class="card shadow-sm p-4">

        <form action="{{ url('/admin/articles') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label">Judul Artikel</label>
                <input type="text"
                       name="judul"
                       class="form-control"
                       value="{{ old('judul') }}"
                       required>

                @error('judul')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Artikel</label>
                <textarea name="isi"
                          class="form-control"
                          rows="6"
                          required>{{ old('isi') }}</textarea>

                @error('isi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Artikel</label>
                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept="image/jpeg,image/png,image/webp">

                <small class="text-muted">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>

                @error('gambar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Status Artikel</label>
                <select name="status" class="form-select" required>
                    <option value="Draft">Draft</option>
                    <option value="Published">Published</option>
                </select>

                @error('status')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-dark">
                Simpan Artikel
            </button>

            <a href="{{ url('/admin/articles') }}"
               class="btn btn-secondary">
                Batal
            </a>

        </form>

    </div>

</div>

@endsection
