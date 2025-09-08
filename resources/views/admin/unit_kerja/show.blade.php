@extends('layout.admin')
@section('content')
    <h3>View Bidang</h3>
    <a href="{{ route('bidang.create') }}" class="tombol">Tambah</a>
    <a href="{{ route('bidang.index') }}" class="tombol">Kembali</a>

    <table>
        <thead>
            <tr>
                <th>Nama Bidang</th>
                <th>Deskripsi</th>
            </tr>
        </thead>


        <tbody>
            <td class="tittle-table">{{ $bidang->nama_bidang }}</td>
            <td>{{ $bidang->deskripsi }}</td>
        </tbody>
    </table>
@endsection