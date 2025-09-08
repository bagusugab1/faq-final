@extends('layout.admin')
@section('content')

<h3>FAQ</h3>
<a href="{{ route('admin.faq.create') }}" class="tombol"><i class="fa-solid fa-plus"></i> Tambah</a>

<form method="GET" action="{{ route('admin.faq.index') }}" style="margin: 15px 0;">
    <input type="text" name="search" placeholder="Cari layanan, bidang, atau pertanyaan" 
           value="{{ request('search') }}" style="padding:5px; width:300px;">
    <button type="submit" class="tombol"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
    <a href="{{ route('admin.faq.index') }}" class="tombol">Reset</a>
</form>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Layanan</th>
            <th>Nama Bidang</th>
            <th>Question</th>
            <th>Answer</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($allfaq as $key => $r)
            <tr>
                <td>{{ $allfaq->firstItem() + $key }}</td>
                
                <td>
                    {{ optional(optional($r->subLayanan)->layanan)->nama_layanan ?? 'N/A' }}
                </td>

                <td>
                    {{ optional(optional(optional($r->subLayanan)->layanan)->unitKerja)->nama_unit_kerja ?? 'Bidang Tidak Ditemukan' }}
                </td>

                <td>{{ \Illuminate\Support\Str::limit($r->question, 50, '...') }}</td>
                <td>{{ \Illuminate\Support\Str::limit($r->answer, 70, '...') }}</td>

                <td class="aksi-cell" style="padding-bottom: 2rem;">
                    <button type="button" class="tombol btn-detail" 
                        data-question="{{ $r->question }}"
                        data-answer="{{ $r->answer }}"
                        data-layanan="{{ optional(optional($r->subLayanan)->layanan)->nama_layanan }}"
                        data-bidang="{{ optional(optional(optional($r->subLayanan)->layanan)->unitKerja)->nama_unit_kerja }}">
                        <i class="fa-solid fa-circle-info"></i> Detail
                    </button>

                    <a href="{{ route('admin.faq.edit', $r->id) }}" class="tombol">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>

                    <form action="{{ route('admin.faq.destroy', $r->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="tombol"
                            onclick="return confirm('Apakah Anda yakin ingin menghapus FAQ ini?')">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="text-align: center;">Data tidak ditemukan</td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $allfaq->links('custom_pagination') }}

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.btn-detail').forEach(btn => {
        btn.addEventListener('click', function () {
            const layanan = this.dataset.layanan ?? 'N/A';
            const bidang = this.dataset.bidang ?? 'N/A';
            const question = this.dataset.question ?? '-';
            const answer = this.dataset.answer ?? '-';

            Swal.fire({
                title: 'Detail FAQ',
                html: `
                    <div style="text-align:left; padding:10px;">
                        <table style="width:100%; border-collapse: collapse;">
                            <tr>
                                <th style="text-align:left; padding:5px; border-bottom:1px solid #ddd;">Layanan</th>
                                <td style="padding:5px; border-bottom:1px solid #ddd;">${layanan}</td>
                            </tr>
                            <tr>
                                <th style="text-align:left; padding:5px; border-bottom:1px solid #ddd;">Bidang</th>
                                <td style="padding:5px; border-bottom:1px solid #ddd;">${bidang}</td>
                            </tr>
                            <tr>
                                <th style="text-align:left; padding:5px; border-bottom:1px solid #ddd;">Question</th>
                                <td style="padding:5px; border-bottom:1px solid #ddd;">${question}</td>
                            </tr>
                            <tr>
                                <th style="text-align:left; padding:5px; border-bottom:1px solid #ddd;">Answer</th>
                                <td style="padding:5px; border-bottom:1px solid #ddd;">${answer}</td>
                            </tr>
                        </table>
                    </div>
                `,
                width: 700,
                confirmButtonText: 'Tutup'
            });
        });
    });
</script>

@endsection
