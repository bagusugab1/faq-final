@extends('layout.admin')

@section('content')
    <div class="container">
        <h2>Daftar Unit Kerja</h2>
        <a href="{{ route('admin.unit_kerja.create') }}" class="btn btn-primary mb-3">+ Tambah Unit Kerja</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Unit Kerja</th>
                    <th>Deskripsi</th>
                    <th>Foto Ketua</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($unitkerjas as $index => $unit)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $unit->nama_unit_kerja }}</td>
                        <td>
                            {{ \Illuminate\Support\Str::limit($unit->deskripsi, 150, '...') }}
                        </td>
                        <td>
                            @if($unit->foto_ketua_unit)
                                <img src="{{ asset('storage/' . $unit->foto_ketua_unit) }}" width="80">
                            @else
                                <small>Tidak ada foto</small>
                            @endif
                        </td>
                        <td>
                            {{-- Tombol Edit --}}
                            <a href="{{ route('admin.unit_kerja.edit', $unit->id) }}" class="btn btn-warning btn-sm">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>

                            {{-- Tombol Hapus --}}
                            <form action="{{ route('admin.unit_kerja.destroy', $unit->id) }}" method="POST"
                                style="display:inline-block;" class="form-hapus">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>

                            {{-- Tombol Detail --}}
                            <button type="button" class="btn btn-info btn-sm btn-detail" 
                                data-nama="{{ $unit->nama_unit_kerja }}"
                                data-deskripsi="{{ $unit->deskripsi }}"
                                data-foto="{{ $unit->foto_ketua_unit ? asset('storage/' . $unit->foto_ketua_unit) : '' }}">
                                <i class="fa-solid fa-circle-info"></i> Detail
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data unit kerja.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal Detail --}}
    <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetailLabel">Detail Unit Kerja</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <h4 id="detailNama"></h4>
                    <p id="detailDeskripsi"></p>
                    <div id="detailFoto"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // konfirmasi hapus
        document.querySelectorAll('.form-hapus').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data yang sudah dihapus tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // notifikasi sukses
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false
            });
        @endif

        // notifikasi gagal
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: "{{ session('error') }}",
            });
        @endif
        
        // show modal detail
        document.querySelectorAll('.btn-detail').forEach(btn => {
            btn.addEventListener('click', function () {
                const nama = this.dataset.nama;
                const deskripsi = this.dataset.deskripsi;
                const foto = this.dataset.foto;

                document.getElementById('detailNama').innerText = "Unit Kerja: " + nama;
                document.getElementById('detailDeskripsi').innerText = deskripsi;

                let fotoDiv = document.getElementById('detailFoto');
                fotoDiv.innerHTML = foto ? `<img src="${foto}" width="200">` : '<small>Tidak ada foto</small>';

                let modal = new bootstrap.Modal(document.getElementById('modalDetail'));
                modal.show();
            });
        });
    </script>
@endpush
