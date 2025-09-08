<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitKerja;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Layanan::with('unitKerja'); // relasi baru

        // Filter berdasarkan unit kerja
        if ($request->filled('unit_kerja_id')) {
            $query->where('unit_kerja_id', $request->unit_kerja_id);
        }

        // Searching nama layanan atau nama unit kerja
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_layanan', 'like', "%{$search}%")
                    ->orWhereHas('unitKerja', function ($q2) use ($search) {
                        $q2->where('nama_unit_kerja', 'like', "%{$search}%");
                    });
            });
        }

        $allLayanan = $query->get();
        $allUnitKerja = UnitKerja::all();

        return view('admin.layanan.index', compact('allLayanan', 'allUnitKerja'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $unitKerjas = UnitKerja::all();
        return view('admin.layanan.create', compact('unitKerjas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'unit_kerja_id' => 'required|exists:unit_kerjas,id'
        ]);

        Layanan::create($validatedData);

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Data layanan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Layanan $layanan)
    {
        $layanan->load('unitKerja'); // pastikan relasi unitKerja ikut diload
        return view('admin.layanan.show', compact('layanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Layanan $layanan)
    {
        $unitKerjas = UnitKerja::all();
        return view('admin.layanan.edit', compact('layanan', 'unitKerjas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Layanan $layanan)
    {
        $validatedData = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'unit_kerja_id' => 'required|exists:unit_kerjas,id'
        ]);

        $layanan->update($validatedData);

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Data layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Layanan $layanan)
    {
        $layanan->delete();

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Data layanan berhasil dihapus.');
    }
}
