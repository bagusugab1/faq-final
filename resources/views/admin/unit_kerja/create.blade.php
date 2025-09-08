@extends('layout.admin')

@section('content')
    <div class="container">
        <h2>Tambah Bidang</h2>
        <form action="{{ route('admin.unit_kerja.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Nama Bidang</label>
                <input type="text" name="nama_unit_kerja" value="{{ old('nama_unit_kerja') }}" class="form-control" required>
                @error('nama_unit_kerja')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Foto Ketua Bidang</label>
                <input type="file" name="foto_ketua_unit" class="form-control">
                @error('foto_ketua_unit')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <a href="{{ route('admin.unit_kerja.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
@endsection
    