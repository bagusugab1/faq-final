<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitKerja;
use App\Models\Faq;
use App\Models\Layanan;
use App\Models\SubLayanan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSuperAdmin = User::where('role', 'super_admin')->count();
        $totalAdminBidang = User::where('role', 'admin_bidang')->count();
        $totalUnitKerja = UnitKerja::count();
        $totalLayanan = Layanan::count();
        $totalSubLayanan = SubLayanan::count();
        $totalFaq = Faq::count();
        $totalUser = User::count();

        return view('admin.dashboard', compact('totalUnitKerja', 'totalLayanan', 'totalFaq', 'totalUser', 'totalSuperAdmin', 'totalAdminBidang'));
    }
}