@extends('layout.admin')
@section('content')
    <h3>Create Layanan</h3>
    <a href="{{ route('layanan.create') }}" class="tombol">Tambah</a>
    <table>
            <tr style="align-items: center; text-align:center; background-color:cornflowerblue;">
                <th style="width:50%;">Nama Unit Kerja</th>
                <th>Nama Layanan</th>
            </tr>
        </thead>
        <tbody>
            <td>{{ $layanan->unitKerja->nama_unit_kerja ?? '-' }}</td>
            <td>{{ $layanan->nama_layanan }}</td>
            
        </tbody>
    </table>

@endsection