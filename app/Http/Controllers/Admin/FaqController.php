<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\UnitKerja;
use App\Models\Layanan;
use App\Models\SubLayanan;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    // Tampilkan daftar FAQ
    public function index(Request $request)
    {
        $search = $request->input('search');

        $allfaq = Faq::with(['subLayanan.layanan.unitKerja'])
            ->when($search, function ($query, $search) {
                $query->where('question', 'like', "%{$search}%")
                    ->orWhere('answer', 'like', "%{$search}%")
                    ->orWhereHas('subLayanan.layanan', fn($q) => $q->where('nama_layanan', 'like', "%{$search}%"))
                    ->orWhereHas('subLayanan.layanan.unitKerja', fn($q) => $q->where('nama_unit_kerja', 'like', "%{$search}%"))
                    ->orWhereHas('subLayanan', fn($q) => $q->where('nama_sub_layanan', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(10);

        return view('admin.faq.index', compact('allfaq'));
    }

    // Form tambah FAQ baru
    public function create()
    {
        $unit_kerja = UnitKerja::all();
        return view('admin.faq.create', compact('unit_kerja'));
    }

    // Simpan FAQ baru
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
            'layanan_id' => 'required|exists:layanans,id',
            'sub_layanan_id' => 'required|exists:sub_layanans,id',
        ]);

        Faq::create($validatedData);

        return redirect()->route('admin.faq.index')->with('success', 'FAQ berhasil ditambahkan.');
    }

    // Form edit FAQ
    public function edit(Faq $faq)
    {
        $unit_kerja = UnitKerja::all();
        $layanan = $faq->unit_kerja_id
            ? Layanan::where('unit_kerja_id', $faq->unit_kerja_id)->get()
            : collect();
        $sub_layanan = $faq->layanan_id
            ? SubLayanan::where('layanan_id', $faq->layanan_id)->get()
            : collect();

        return view('admin.faq.edit', compact('faq', 'unit_kerja', 'layanan', 'sub_layanan'));
    }

    // Update FAQ
    public function update(Request $request, Faq $faq)
    {
        $validatedData = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
            'layanan_id' => 'required|exists:layanans,id',
            'sub_layanan_id' => 'required|exists:sub_layanans,id',
        ]);

        $faq->update($validatedData);

        return redirect()->route('admin.faq.index')->with('success', 'FAQ berhasil diperbarui.');
    }

    // Hapus FAQ
    public function destroy(Faq $faq)
    {
        $faq->delete();
        return redirect()->route('admin.faq.index')->with('success', 'FAQ berhasil dihapus.');
    }

    // AJAX: Ambil layanan berdasarkan unit kerja
    public function getLayananByUnitKerja($unitKerjaId)
    {
        $layanan = Layanan::where('unit_kerja_id', $unitKerjaId)
            ->select('id', 'nama_layanan')
            ->get();

        return response()->json($layanan);
    }

    // AJAX: Ambil sub layanan berdasarkan layanan
    public function getSubLayananByLayanan($layananId)
    {
        $sub_layanan = SubLayanan::where('layanan_id', $layananId)
            ->select('id', 'nama_sub_layanan')
            ->get();

        return response()->json($sub_layanan);
    }
}
