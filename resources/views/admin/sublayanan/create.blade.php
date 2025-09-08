@extends('layout.admin')

@section('content')
<h3>Tambah Sub Layanan</h3>

<form action="{{ route('admin.sublayanan.store') }}" method="POST">
    @csrf

    {{-- Pilih Unit Kerja --}}
    <div class="form-group">
        <label for="unit_kerja">Pilih Unit Kerja</label>
        <select name="unit_kerja_id" id="unit_kerja" required>
            <option value="">-- Pilih Unit Kerja --</option>
            @foreach ($unitKerja as $u)
                <option value="{{ $u->id }}">{{ $u->nama_unit_kerja }}</option>
            @endforeach
        </select>
    </div>

    {{-- Pilih Layanan --}}
    <div class="form-group">
        <label for="layanan_id">Pilih Layanan</label>
        <select name="layanan_id" id="layanan_id" required>
            <option value="">-- Pilih Layanan --</option>
            {{-- Opsi layanan akan diisi via JS --}}
        </select>
    </div>

    {{-- Nama Sub Layanan --}}
    <div class="form-group">
        <label for="nama_sub_layanan">Nama Sub Layanan</label>
        <input type="text" name="nama_sub_layanan" id="nama_sub_layanan" placeholder="Nama Sub Layanan" required>
    </div>

    <button type="submit" class="tombol">Simpan</button>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const unitSelect = document.getElementById('unit_kerja');
    const layananSelect = document.getElementById('layanan_id');

    // Preload data Unit Kerja + Layanan dari controller
    const unitData = @json($unitKerja);

    unitSelect.addEventListener('change', function() {
        const unitId = this.value;
        layananSelect.innerHTML = '<option value="">-- Pilih Layanan --</option>';

        if(unitId){
            const selectedUnit = unitData.find(u => u.id == unitId);
            if(selectedUnit && selectedUnit.layanans.length){
                selectedUnit.layanans.forEach(l => {
                    const option = document.createElement('option');
                    option.value = l.id;
                    option.text = l.nama_layanan;
                    layananSelect.appendChild(option);
                });
            }
        }
    });
});
</script>
@endsection
