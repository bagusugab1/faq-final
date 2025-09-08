<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubLayanan;
use App\Models\Layanan;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

class SubLayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SubLayanan::with('layanan.unitKerja');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_sub_layanan', 'like', "%{$search}%")
                ->orWhereHas('layanan', function ($q) use ($search) {
                    $q->where('nama_layanan', 'like', "%{$search}%")
                        ->orWhereHas('unitKerja', function ($q2) use ($search) {
                            $q2->where('nama_unit_kerja', 'like', "%{$search}%");
                        });
                });
        }

        // Gunakan paginate supaya lebih ringan
        $subs = $query->paginate(10);

        return view('admin.sublayanan.index', compact('subs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil semua Unit Kerja beserta layanan untuk preload dropdown
        $unitKerja = UnitKerja::with('layanans')->get();

        return view('admin.sublayanan.create', compact('unitKerja'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_sub_layanan' => 'required|string|max:255',
            'layanan_id' => 'required|exists:layanans,id',
        ]);

        SubLayanan::create($validated);

        return redirect()->route('admin.sublayanan.index')
            ->with('success', 'Sub Layanan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SubLayanan $sublayanan)
    {
        $unitKerja = UnitKerja::with('layanans')->get();

        // Ambil Layanan yang sesuai dengan Unit Kerja sublayanan saat ini
        $selectedUnitId = $sublayanan->layanan->unit_kerja_id ?? null;
        $layanans = $selectedUnitId ? Layanan::where('unit_kerja_id', $selectedUnitId)->get() : collect();

        return view('admin.sublayanan.edit', compact('sublayanan', 'unitKerja', 'layanans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SubLayanan $sublayanan)
    {
        $validated = $request->validate([
            'nama_sub_layanan' => 'required|string|max:255',
            'layanan_id' => 'required|exists:layanans,id',
        ]);

        $sublayanan->update($validated);

        return redirect()->route('admin.sublayanan.index')
            ->with('success', 'Sub Layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SubLayanan $sublayanan)
    {
        $sublayanan->delete();

        return redirect()->route('admin.sublayanan.index')
            ->with('success', 'Sub Layanan berhasil dihapus.');
    }

    /**
     * Endpoint AJAX untuk ambil layanan sesuai unit kerja
     */
    public function getLayananByUnitKerja($unitKerjaId)
    {
        $layanans = Layanan::where('unit_kerja_id', $unitKerjaId)
            ->select('id', 'nama_layanan') // field penting saja
            ->get();

        return response()->json($layanans);
    }
}
