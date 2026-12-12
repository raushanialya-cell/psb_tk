<?php

namespace App\Http\Controllers;

use App\Models\OrangTua;
use Illuminate\Http\Request;

class OrangTuaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $data = OrangTua::when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_ayah', 'like', "%{$search}%")
                  ->orWhere('nama_ibu', 'like', "%{$search}%")
                  ->orWhere('nama_wali', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        })->latest()->paginate(10)->withQueryString();

        return view('orang_tua.index', compact('data'));
    }

    public function create()
    {
        return view('orang_tua.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ayah' => 'nullable|required_without_all:nama_ibu,nama_wali|string|max:255',
            'nama_ibu' => 'nullable|string|max:255',
            'nama_wali' => 'nullable|string|max:255',
            'pekerjaan' => 'nullable|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        OrangTua::create($validated);

        return redirect()->route('orang-tua.index')
            ->with('success', 'Data orang tua berhasil ditambahkan.');
    }

    public function edit(OrangTua $orang_tua)
    {
        return view('orang_tua.edit', compact('orang_tua'));
    }

    public function update(Request $request, OrangTua $orang_tua)
    {
        $validated = $request->validate([
            'nama_ayah' => 'nullable|required_without_all:nama_ibu,nama_wali|string|max:255',
            'nama_ibu' => 'nullable|string|max:255',
            'nama_wali' => 'nullable|string|max:255',
            'pekerjaan' => 'nullable|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        $orang_tua->update($validated);

        return redirect()->route('orang-tua.index')
            ->with('success', 'Data orang tua berhasil diperbarui.');
    }

    public function destroy(OrangTua $orang_tua)
    {
        if ($orang_tua->calonSiswa()->exists()) {
            return back()->with('error',
                'Data tidak dapat dihapus karena masih terhubung dengan calon siswa.');
        }

        $orang_tua->delete();

        return redirect()->route('orang-tua.index')
            ->with('success', 'Data orang tua berhasil dihapus.');
    }
}