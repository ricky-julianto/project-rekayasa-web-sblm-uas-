
@extends('layouts.admin')

@section('title', 'Data Artikel')

@section('content')

<div class="mb-4">

    <div class="bg-dark text-white rounded-3 p-4 mb-3">
        <h2 class="fw-bold mb-2">Data Artikel</h2>
        <p class="mb-0 text-white-50" style="font-size: 12px;">
            Kelola artikel HOLLOW.MARCH.
        </p>
    </div>

    <div class="d-flex justify-content-end">
        <a href="{{ url('/admin/articles/create') }}" class="btn btn-dark">
            + Tambah Artikel
        </a>
    </div>

</div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($articles as $article)
                        <tr>
                            <td>{{ $articles->firstItem() + $loop->index }}</td>

                            <td>
                                @if ($article->gambar)
                                    <img src="{{ asset('storage/' . $article->gambar) }}"
                                         width="70"
                                         height="60"
                                         style="object-fit: cover;">
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $article->judul }}</td>

                            <td>
                                <span class="badge {{ $article->status == 'Published' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $article->status }}
                                </span>
                            </td>

                            <td>{{ $article->created_at->format('d-m-Y') }}</td>

                            <td>
                                <a href="{{ url('/admin/articles/' . $article->id . '/edit') }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ url('/admin/articles/' . $article->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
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
                            <td colspan="6" class="text-center py-4">
                                Belum ada artikel.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $articles->links() }}
    </div>

</div>

@endsection
