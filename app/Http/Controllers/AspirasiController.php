<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;

class AspirasiController extends Controller
{
    /* =========================
     | HALAMAN SISWA
     ========================= */

    // Daftar pengaduan siswa
    public function index()
    {
        $aspirasis = Aspirasi::with('kategori')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('siswa.aspirasi.index', compact('aspirasis'));
    }

    // Form buat pengaduan
    public function create()
    {
        $kategoris = Kategori::all();
        return view('siswa.aspirasi.create', compact('kategoris'));
    }

    // Simpan pengaduan
    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'lokasi'      => 'required|string|max:255',
            'keterangan'  => 'required|string',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // upload foto (jika ada)
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('aspirasi', 'public');
        }

        Aspirasi::create([
            'user_id'     => Auth::id(),
            'judul'       => $request->judul,
            'kategori_id' => $request->kategori_id,
            'lokasi'      => $request->lokasi,
            'keterangan'  => $request->keterangan,
            'foto'        => $fotoPath,
            'status'      => 'pending',
        ]);

        return redirect()
            ->route('aspirasi.index')
            ->with('success', 'Pengaduan berhasil dikirim');
    }

    /* =========================
     | HALAMAN ADMIN
     ========================= */

    // Admin lihat semua pengaduan
    public function adminIndex()
    {
        $aspirasis = Aspirasi::with(['user', 'kategori'])
            ->latest()
            ->get();

        return view('admin.pengaduan.index', compact('aspirasis'));
    }

    // Admin update status pengaduan
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai',
        ]);

        $aspirasi = Aspirasi::findOrFail($id);
        $aspirasi->status = $request->status;
        $aspirasi->save();

        return back()->with('success', 'Status pengaduan berhasil diperbarui');
    }
}
