<?php

namespace App\Http\Controllers;

use App\Models\Masukan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MasukanController extends Controller
{
    /**
     * Simpan masukan dari user dan kirim email ke admin
     */
    public function store(Request $request)
    {
        // ✅ Validasi input + reCAPTCHA
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'saran' => 'required|string',
            'g-recaptcha-response' => 'required' // Tambahan wajib untuk reCAPTCHA
        ]);

        // ✅ Verifikasi token reCAPTCHA ke Google
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => env('RECAPTCHA_SECRET_KEY'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        $result = $response->json();

        // Jika gagal verifikasi reCAPTCHA
        if (!($result['success'] ?? false)) {
            return back()->withErrors(['captcha' => 'Verifikasi reCAPTCHA gagal.'])->withInput();
        }

        // ✅ Simpan ke database jika reCAPTCHA lolos
        Masukan::create($validated);

        return redirect()->back()->with('success', 'Masukan berhasil dikirim!');
    }

    /**
     * Menampilkan daftar masukan dengan pencarian & pagination
     */
    public function index(Request $request)
    {
        $query = Masukan::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('saran', 'like', "%{$search}%");
            });
        }

        $masukan = $query->latest()->paginate(10);

        return view('admin.masukan.index', compact('masukan'));
    }

    /**
     * Hapus masukan
     */
    public function destroy($id)
    {
        $masukan = Masukan::findOrFail($id);
        $masukan->delete();

        return redirect()->route('masukan.index')->with('success', 'Masukan berhasil dihapus.');
    }
}
