@extends('layout.admin')
@section('content')
    <h3>Create Layanan</h3>
    <a href="{{ route('faq.create') }}" class="tombol">Tambah</a>
    <table>
        <thead>
            <tr>
                <th>Nama Bidang</th>
                <th>Nama Layanan</th>
                <th>Pertanyaan</th>
                <th>Jawaban</th>
            </tr>
        </thead>


        <tbody>
            <td>{{ $faq->bidang->nama_bidang }}</td>
            <td>{{ $faq->layanan->nama_layanan }}</td>
            <td>{{ $faq->question }}</td>
            <td>{{ $faq->answer }}</td>
        </tbody>
    </table>
@endsection