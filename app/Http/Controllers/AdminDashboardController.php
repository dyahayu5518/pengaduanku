<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        // ================= QUERY DASAR =================
        $query = Pengaduan::query();

        // ================= FILTER TANGGAL =================
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        } elseif ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        } elseif ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // ================= STATISTIK UTAMA =================
        $totalPengaduan = (clone $query)->count();
        $totalUser = User::where('role','siswa')->count(); // user tidak difilter tanggal
        $pengaduanAktif = (clone $query)
            ->whereIn('status',['menunggu','diproses'])
            ->count();

        // ================= STATISTIK STATUS =================
        $menunggu = (clone $query)->where('status', 'menunggu')->count();
        $diproses = (clone $query)->where('status', 'diproses')->count();
        $selesai  = (clone $query)->where('status', 'selesai')->count();
        $ditolak  = (clone $query)->where('status','ditolak')->count();

        // ================= PENGADUAN TERBARU =================
        $terbaru = (clone $query)
            ->latest()
            ->limit(5)
            ->get();

        // ================= VIEW =================
        return view('admin.pengaduan.dashboard', compact(
            'totalPengaduan',
            'totalUser',
            'pengaduanAktif',
            'menunggu',
            'diproses',
            'selesai',
            'ditolak',
            'terbaru'
        ));
    }
}
