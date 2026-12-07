@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <div class="bg-dark text-white rounded-3 p-4 mb-3">
            <h2 class="fw-bold mb-2">Manajemen Profil Perusahaan</h2>
            <p class="mb-0 text-white-50" style="font-size: 12px;">
                Kelola informasi profil perusahaan HOLLOW.MARCH.
            </p>
        </div>
        <div class="d-flex justify-content-end">
            <a href="{{ route('company-profiles.create') }}" class="btn btn-dark">
                + Tambah Profil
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
                            <th>Nama Perusahaan</th>
                            <th>Deskripsi</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($profiles as $profile)
                            <tr>
                                <td>{{ $loop->iteration + $profiles->firstItem() - 1 }}</td>
                                <td>{{ $profile->nama_perusahaan }}</td>
                                <td>{{ $profile->deskripsi ?? '-' }}</td>
                                <td>{{ $profile->email ?? '-' }}</td>
                                <td>{{ $profile->telepon ?? '-' }}</td>
                                <td>{{ $profile->alamat ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('company-profiles.edit', $profile->id) }}"
                                       class="btn btn-warning btn-sm mb-1">
                                        Edit
                                    </a>

                                    <form action="{{ route('company-profiles.destroy', $profile->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus profil ini?')">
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
                                    Belum ada data profil perusahaan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $profiles->links() }}
        </div>
    </div>
</div>
@endsection
