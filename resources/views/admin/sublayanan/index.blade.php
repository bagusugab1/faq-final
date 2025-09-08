@extends('layout.admin')
@section('content')
<h3>Daftar Sub Layanan</h3>
<a href="{{ route('admin.sublayanan.create') }}" class="tombol">+ Tambah Sub Layanan</a>

{{-- Form Pencarian --}}
<form method="GET" action="{{ route('admin.sublayanan.index') }}" style="margin: 15px 0;">
    <input type="text" name="search" placeholder="Cari sub layanan, layanan, atau unit kerja..."
           value="{{ request('search') }}">
    <button type="submit" class="tombol">Cari</button>
</form>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Sub Layanan</th>
            <th>Layanan</th>
            <th>Unit Kerja</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($subs as $i => $s)
        <tr>
            <td>
                {{ $subs->firstItem() + $i }}
            </td>
            <td>{{ $s->nama_sub_layanan }}
                
            </td>
            <td>{{ $s->layanan->nama_layanan ?? '-' }}</td>
            <td>{{ $s->layanan->unitKerja->nama_unit_kerja ?? '-' }}</td>
            <td class="aksi-cell">
                <button class="tombol" onclick="openModal({{ $s->id }})"><i class="fa-solid fa-circle-info" class="tombol"></i> Detail</button>
                <a href="{{ route('admin.sublayanan.edit', $s->id) }}" class="tombol"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                <form action="{{ route('admin.sublayanan.destroy', $s->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="tombol" onclick="return confirm('Yakin hapus?')">
                        <i class="fa-solid fa-trash"></i>Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align: center;">Data tidak ditemukan</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $subs->links('custom_pagination') }}

{{-- Modal Pop-up --}}
<div id="subModal" class="modal-overlay">
    <div class="modal-box">
        <span class="modal-close" onclick="closeModal()">✕</span>
        <h3 class="modal-title">Detail Sub Layanan</h3>
        <div class="modal-content">
            <p><strong>Nama Sub Layanan:</strong> <span id="modalNama"></span></p>
            <p><strong>Layanan:</strong> <span id="modalLayanan"></span></p>
            <p><strong>Unit Kerja:</strong> <span id="modalUnitKerja"></span></p>
        </div>
        <div class="modal-footer">
            <button class="tombol" onclick="closeModal()">Tutup</button>
        </div>
    </div>
</div>

<style>
/* Overlay */
.modal-overlay {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.6);
    justify-content: center;
    align-items: center;
    z-index: 1000;
    animation: fadeIn 0.3s ease;
}

/* Box */
.modal-box {
    background: #fff;
    padding: 20px 25px;
    border-radius: 12px;
    width: 420px;
    max-width: 95%;
    box-shadow: 0 6px 18px rgba(0,0,0,0.3);
    position: relative;
    animation: slideDown 0.3s ease;
}

/* Title */
.modal-title {
    margin-top: 0;
    font-size: 20px;
    font-weight: bold;
    border-bottom: 1px solid #ddd;
    padding-bottom: 8px;
}

/* Content */
.modal-content p {
    margin: 10px 0;
    font-size: 15px;
    line-height: 1.5;
}

/* Close button */
.modal-close {
    position: absolute;
    top: 12px;
    right: 15px;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    color: #666;
}
.modal-close:hover {
    color: #d00;
}

/* Footer */
.modal-footer {
    margin-top: 15px;
    text-align: right;
}

/* Animations */
@keyframes fadeIn {
    from { background: rgba(0,0,0,0); }
    to { background: rgba(0,0,0,0.6); }
}
@keyframes slideDown {
    from { transform: translateY(-20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
</style>

<script>
const subData = @json($subs->items());

function openModal(id) {
    const sub = subData.find(s => s.id === id);
    if (!sub) return;

    document.getElementById('modalNama').textContent = sub.nama_sub_layanan ?? '-';
    document.getElementById('modalLayanan').textContent = sub.layanan?.nama_layanan ?? '-';
    document.getElementById('modalUnitKerja').textContent = sub.layanan?.unit_kerja?.nama_unit_kerja ?? '-';

    document.getElementById('subModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('subModal').style.display = 'none';
}

// Tutup modal kalau klik area luar box
document.getElementById('subModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>
@endsection
