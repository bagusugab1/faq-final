@extends('layout.admin')
@section('content')
    <h3>Edit Layanan</h3>
    <form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="unit_kerja_id">Pilih Unit Kerja:</label>
            <select name="unit_kerja_id" id="unit_kerja_id" required>
                <option value="">-- Pilih Unit Kerja --</option>
                @foreach ($unitKerjas as $u)
                    <option value="{{ $u->id }}" {{ $layanan->unit_kerja_id == $u->id ? 'selected' : '' }}>
                        {{ $u->nama_unit_kerja }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="nama_layanan">Edit Nama Layanan</label>
            <input type="text" name="nama_layanan" id="nama_layanan"
                   value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required>
        </div>

        <button type="submit" class="tombol">Update</button>
    </form>
@endsection
