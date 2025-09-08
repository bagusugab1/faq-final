@extends('layout.admin')

@section('content')
    <div class="container">
        <h2>Edit Bidang</h2>
        <form action="{{ route('admin.unit_kerja.update', $unitKerja->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Bidang</label>
                <input type="text" name="nama_unit_kerja"
                       value="{{ old('nama_unit_kerja', $unitKerja->nama_unit_kerja) }}"
                       class="form-control" required>
                @error('nama_unit_kerja')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $unitKerja->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Foto Ketua Bidang</label><br>
                @if($unitKerja->foto_ketua_unit)
                    <img src="{{ asset('storage/' . $unitKerja->foto_ketua_unit) }}" width="100" class="mb-2"><br>
                @endif
                <input type="file" name="foto_ketua_unit" class="form-control">
                @error('foto_ketua_unit')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <a href="{{ route('admin.unit_kerja.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-success">Update</button>
        </form>
    </div>
@endsection
