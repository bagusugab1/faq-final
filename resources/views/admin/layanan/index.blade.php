@extends('layout.admin')
@section('content')
    <h3>Layanan</h3>
    <a href="{{ route('admin.layanan.create') }}" class="tombol"><i class="fa-solid fa-plus"></i> Tambah</a>

    <!-- Form Filter dan Search -->
    <form method="GET" action="{{ route('admin.layanan.index') }}" style="margin-bottom: 20px;">
        <select name="unit_kerja_id">
            <option value="">-- Semua Unit Kerja --</option>
            @foreach($allUnitKerja as $uk)
                <option value="{{ $uk->id }}" {{ request('unit_kerja_id') == $uk->id ? 'selected' : '' }}>
                    {{ $uk->nama_unit_kerja }}
                </option>
            @endforeach
        </select>

        <input type="text" name="search" placeholder="Cari layanan..." value="{{ request('search') }}" />

        <button type="submit" class="tombol"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
        <a href="{{ route('admin.layanan.index') }}" class="tombol">Reset</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Nama Unit Kerja</th>
                <th style="width: 23%;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($allLayanan as $key => $r)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $r->nama_layanan }}</td>
                    <td>{{ $r->unitKerja->nama_unit_kerja ?? '-' }}</td>
                    <td>
                        <form action="{{ route('admin.layanan.destroy', $r->id) }}" method="POST">
                            <a href="{{ route('admin.layanan.show', $r->id) }}" class="tombol"><i class="fa-solid fa-circle-info"></i>
                                Detail</a>
                            <a href="{{ route('admin.layanan.edit', $r->id) }}" class="tombol"><i
                                    class="fa-solid fa-pen-to-square"></i> Edit</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="tombol"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus layanan ini?')"><i
                                    class="fa-solid fa-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">Data tidak ditemukan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection