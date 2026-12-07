@extends('layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="mb-4">
        <div class="bg-dark text-white rounded-3 p-4 mb-3">
            <h2 class="fw-bold mb-2">Manajemen Galeri</h2>
            <p class="mb-0 text-white-50" style="font-size: 12px;">
                Kelola koleksi galeri HOLLOW.MARCH.
            </p>
        </div>
        <div class="d-flex justify-content-end">
            <a href="{{ route('galleries.create') }}" class="btn btn-dark">
                + Tambah Galeri
            </a>
        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($galleries as $gallery)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $gallery->gambar) }}"
                                 width="100" alt="{{ $gallery->judul }}">
                        </td>
                        <td>{{ $gallery->judul }}</td>
                        <td>{{ $gallery->deskripsi }}</td>
                        <td>
                            <a href="{{ route('galleries.edit', $gallery->id) }}"
                               class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('galleries.destroy', $gallery->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus galeri ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada data galeri.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $galleries->links() }}
</div>
@endsection
