@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Edit Profil Perusahaan</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('company-profiles.update', $companyProfile->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Perusahaan</label>
                    <input type="text" name="nama_perusahaan"
                           class="form-control"
                           value="{{ old('nama_perusahaan', $companyProfile->nama_perusahaan) }}">
                    @error('nama_perusahaan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $companyProfile->deskripsi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           class="form-control"
                           value="{{ old('email', $companyProfile->email) }}">
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="telepon"
                           class="form-control"
                           value="{{ old('telepon', $companyProfile->telepon) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="alamat"
                           class="form-control"
                           value="{{ old('alamat', $companyProfile->alamat) }}">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('company-profiles.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
