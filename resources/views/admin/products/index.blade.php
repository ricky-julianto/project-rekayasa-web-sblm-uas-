@extends('layouts.admin')
@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <div class="bg-dark text-white rounded-3 p-4 mb-3">
            <h2 class="fw-bold mb-2">Manajemen Produk/Layanan</h2>
            <p class="mb-0 text-white-50" style="font-size: 12px;">
                Kelola data produk HOLLOW.MARCH.
            </p>
        </div>
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ url('/admin/reports/products') }}" class="btn btn-danger">
                Ekspor PDF
            </a>
            <a href="{{ route('products.create') }}" class="btn btn-dark">
                + Tambah Produk
            </a>
        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td>{{ $loop->iteration + $products->firstItem() - 1 }}</td>

                                <td>
                                   @if($product->gambar)
                                <img
                                src="{{ str_starts_with($product->gambar, 'images/') ? asset($product->gambar)
                                : asset('storage/' . $product->gambar) }}" width="70" height="70"
                                  style="object-fit: cover; border-radius: 5px;" alt="Gambar produk">
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>{{ $product->nama_produk }}</td>
                                <td>{{ $product->kategori ?? '-' }}</td>
                                <td>{{ $product->harga ?? '-' }}</td>
                                <td>{{ $product->status }}</td>

                                <td>
                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="btn btn-warning btn-sm mb-1">
                                        Edit
                                    </a>

                                    <form action="{{ route('products.destroy', $product->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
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
                                <td colspan="7" class="text-center">
                                    Belum ada data produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
