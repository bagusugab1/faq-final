<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\PageView;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LandingPageController extends Controller
{
    public function index(Request $request)
    {
        // Ambil semua FAQ
        $faqs = Faq::with(['subLayanan.layanan.unitKerja'])->get();

        // Nama halaman / landing page
        $pageName = 'tamplate';

        // Cek apakah user sudah punya cookie "visited"
        if (!$request->cookie('visited')) {
            // Simpan page view baru
            PageView::create([
                'page' => $pageName,
                'ip' => $request->ip(),
                'cookie_id' => uniqid(), // bisa pakai id unik
            ]);
        }

        // Total view landing page
        $totalViews = PageView::where('page', $pageName)->count();

        // Kembalikan view dengan cookie
        $response = response()->view('tamplate', compact('faqs', 'totalViews'));

        if (!$request->cookie('visited')) {
            // cookie berlaku 1 hari (1440 menit)
            $response->cookie('visited', true, 1440);
        }

        return $response;
    }
    public function search(Request $request)
    {
        $keyword = $request->get('keyword');

        $faqs = Faq::with(['layanan.unitKerja'])
            ->where('question', 'LIKE', "%$keyword%")
            ->orWhere('answer', 'LIKE', "%$keyword%")
            ->orWhereHas('layanan', function ($q) use ($keyword) {
                $q->where('nama_layanan', 'LIKE', "%$keyword%")
                    ->orWhereHas('unitKerja', function ($q2) use ($keyword) {
                        $q2->where('nama_unit', 'LIKE', "%$keyword%");
                    });
            })
            ->get();

        return response()->json($faqs);
    }


}
