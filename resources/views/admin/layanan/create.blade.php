@extends('layout.admin')
@section('content')
    <h3>Create Layanan</h3>
    <form action="{{ route('admin.layanan.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="unit_kerja_id">Pilih Unit Kerja</label>
            <select name="unit_kerja_id" id="unit_kerja_id" required>
                <option value="">-- Pilih Unit Kerja --</option>
                @foreach ($unitKerjas as $u)
                    <option value="{{ $u->id }}">{{ $u->nama_unit_kerja }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="nama_layanan">Nama Layanan</label>
            <input type="text" name="nama_layanan" id="nama_layanan" placeholder="Nama Layanan" required>
        </div>

        <button type="submit" class="tombol">Submit</button>
    </form>
@endsection
