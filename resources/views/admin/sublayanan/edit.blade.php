@extends('layout.admin')

@section('content')
<h3>Edit Sub Layanan</h3>

<form action="{{ route('admin.sublayanan.update', $sublayanan->id) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- Pilih Unit Kerja --}}
    <div class="form-group">
        <label for="unit_kerja">Pilih Unit Kerja</label>
        <select name="unit_kerja_id" id="unit_kerja" required>
            <option value="">-- Pilih Unit Kerja --</option>
            @foreach ($unitKerja as $u)
                <option value="{{ $u->id }}" {{ ($sublayanan->layanan->unit_kerja_id ?? '') == $u->id ? 'selected' : '' }}>
                    {{ $u->nama_unit_kerja }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Pilih Layanan --}}
    <div class="form-group">
        <label for="layanan_id">Pilih Layanan</label>
        <select name="layanan_id" id="layanan_id" required>
            <option value="">-- Pilih Layanan --</option>
            @foreach ($layanans as $l)
                <option value="{{ $l->id }}" {{ $sublayanan->layanan_id == $l->id ? 'selected' : '' }}>
                    {{ $l->nama_layanan }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Nama Sub Layanan --}}
    <div class="form-group">
        <label for="nama_sub_layanan">Nama Sub Layanan</label>
        <input type="text" name="nama_sub_layanan" id="nama_sub_layanan"
               value="{{ $sublayanan->nama_sub_layanan }}" placeholder="Nama Sub Layanan" required>
    </div>

    <button type="submit" class="tombol">Update</button>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const unitSelect = document.getElementById('unit_kerja');
    const layananSelect = document.getElementById('layanan_id');

    const unitData = @json($unitKerja); // preload semua data unit kerja + layanan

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
