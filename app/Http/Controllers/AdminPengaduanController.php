<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use Illuminate\Http\Request;

class AdminPengaduanController extends Controller
{
    public function index()
    {
        $aspirasis = Aspirasi::with('user')->latest()->get();
        return view('admin.pengaduan.index', compact('aspirasis'));
    }

    public function show($id)
    {
        $aspirasi = Aspirasi::with('user')->findOrFail($id);
        return view('admin.pengaduan.detail', compact('aspirasi'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai',
            'tanggapan_admin' => 'nullable|string',
        ]);
    
        $aspirasi = Aspirasi::findOrFail($id);
    
        $aspirasi->update([
            'status' => $request->status,
            'tanggapan_admin' => $request->tanggapan_admin,
        ]);
    
        return back()->with('success', 'Tanggapan berhasil disimpan');
    }
    

}
