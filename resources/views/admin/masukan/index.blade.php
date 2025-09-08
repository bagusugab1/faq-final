@extends('layout.admin')

@section('content')
<div class="container" style="padding:1rem 2rem;">
    <h3>Daftar Masukan</h3>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form Search --}}
    <form method="GET" action="{{ route('admin.masukan.index') }}" style="margin-bottom: 15px; display:flex; gap:10px; align-items:center;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau saran..."
            style="padding:5px; width:250px; border-radius:5px; border:1px solid #ccc;">
        <button type="submit" class="btn btn-primary" style="padding:5px 10px;"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Saran</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($masukan as $index => $m)
                <tr>
                    <td>{{ $masukan->firstItem() + $index }}</td>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->email }}</td>
                    <td>{{ $m->saran }}</td>
                    <td>{{ $m->created_at->format('d-m-Y') }}</td>
                    <td>
                        <form action="{{ route('admin.masukan.destroy', $m->id) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data ditemukan</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $masukan->links('custom_pagination') }}
    </div>
</div>
@endsection
