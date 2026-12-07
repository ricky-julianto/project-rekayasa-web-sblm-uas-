
@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Edit Galeri</h2>

    <form action="{{ route('galleries.update', $gallery->id) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Judul Galeri</label>
            <input type="text" name="judul" class="form-control"
                   value="{{ old('judul', $gallery->judul) }}">
            @error('judul')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control"
                      rows="4">{{ old('deskripsi', $gallery->deskripsi) }}</textarea>
            @error('deskripsi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Saat Ini</label><br>
            <img src="{{ asset('storage/' . $gallery->gambar) }}"
                 width="150" alt="{{ $gallery->judul }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Ganti Gambar (Opsional)</label>
            <input type="file" name="gambar" class="form-control"
                   accept="image/*">
            @error('gambar')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update Galeri</button>
        <a href="{{ route('galleries.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
