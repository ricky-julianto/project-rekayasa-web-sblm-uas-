@extends('layouts.admin')

@section('title', 'Edit Artikel')

@section('content')

<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Edit Artikel</h2>
        <p class="text-muted">Ubah informasi artikel.</p>
    </div>

    <div class="card shadow-sm p-4">

        <form action="{{ url('/admin/articles/' . $article->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul Artikel</label>
                <input type="text"
                       name="judul"
                       class="form-control"
                       value="{{ old('judul', $article->judul) }}"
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
                          required>{{ old('isi', $article->isi) }}</textarea>
                @error('isi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Saat Ini</label>

                @if($article->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $article->gambar) }}"
                             alt="Gambar artikel"
                             style="max-width: 200px;">
                    </div>
                @else
                    <p class="text-muted">Belum ada gambar.</p>
                @endif

                <label class="form-label">Ganti Gambar</label>
                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept="image/jpeg,image/png,image/webp">

                @error('gambar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Status Artikel</label>
                <select name="status" class="form-select" required>
                    <option value="Draft" {{ old('status', $article->status) == 'Draft' ? 'selected' : '' }}>Draft</option>
                    <option value="Published" {{ old('status', $article->status) == 'Published' ? 'selected' : '' }}>Published</option>
                </select>

                @error('status')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-dark">
                Simpan Perubahan
            </button>

            <a href="{{ url('/admin/articles') }}" class="btn btn-secondary">
                Batal
            </a>

        </form>

    </div>

</div>

@endsection
