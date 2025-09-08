<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

class UnitKerjaController extends Controller
{
    public function index()
    {
        $unitkerjas = UnitKerja::latest()->get();
        return view('admin.unit_kerja.index', compact('unitkerjas'));
    }

    public function create()
    {
        return view('admin.unit_kerja.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_unit_kerja' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto_ketua_unit' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $path = null;
        if ($request->hasFile('foto_ketua_unit')) {
            $path = $request->file('foto_ketua_unit')->store('unit_kerja', 'public');
        }

        UnitKerja::create([
            'nama_unit_kerja' => $request->nama_unit_kerja,
            'deskripsi' => $request->deskripsi,
            'foto_ketua_unit' => $path
        ]);

        return redirect()->route('admin.unit_kerja.index')->with('success', 'Data unit kerja berhasil disimpan.');
    }

    public function edit(UnitKerja $unitKerja)
    {
        return view('admin.unit_kerja.edit', compact('unitKerja'));
    }

    public function update(Request $request, UnitKerja $unitKerja)
    {
        $request->validate([
            'nama_unit_kerja' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto_ketua_unit' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $path = $unitKerja->foto_ketua_unit;

        if ($request->hasFile('foto_ketua_unit')) {
            if ($unitKerja->foto_ketua_unit && Storage::disk('public')->exists($unitKerja->foto_ketua_unit)) {
                Storage::disk('public')->delete($unitKerja->foto_ketua_unit);
            }
            $path = $request->file('foto_ketua_unit')->store('unit_kerja', 'public');
        }

        $unitKerja->update([
            'nama_unit_kerja' => $request->nama_unit_kerja,
            'deskripsi' => $request->deskripsi,
            'foto_ketua_unit' => $path
        ]);

        return redirect()->route('admin.unit_kerja.index')->with('success', 'Data unit kerja berhasil diupdate.');
    }


    public function destroy($id)
    {
        try {
            $unitkerja = UnitKerja::findOrFail($id);

            // cek relasi ke layanan
            if ($unitkerja->layanans()->count() > 0) {
                return redirect()->route('admin.unit_kerja.index')
                    ->with('error', 'Unit kerja tidak bisa dihapus karena masih memiliki data layanan.');
            }

            // hapus file foto jika ada
            if ($unitkerja->foto_ketua_unit && Storage::disk('public')->exists($unitkerja->foto_ketua_unit)) {
                Storage::disk('public')->delete($unitkerja->foto_ketua_unit);
            }

            // hapus data unit kerja
            $unitkerja->delete();

            return redirect()->route('admin.unit_kerja.index')
                ->with('success', 'Unit kerja dan file fotonya berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.unit_kerja.index')
                ->with('error', 'Terjadi kesalahan saat menghapus unit kerja.');
        }
    }
}
