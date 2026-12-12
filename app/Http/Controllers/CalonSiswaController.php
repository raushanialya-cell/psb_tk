<?php

namespace App\Http\Controllers;

use App\Models\CalonSiswa;
use App\Models\OrangTua;
use Illuminate\Http\Request;

class CalonSiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $data = CalonSiswa::with('orangTua')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('nama_panggilan', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('calon_siswa.index', compact('data'));
    }

    public function create()
    {
        $orangTua = OrangTua::orderBy('nama_ayah')->get();

        return view('calon_siswa.create', compact('orangTua'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'orang_tua_id' => 'required|exists:orang_tua,id',
            'nama_lengkap' => 'required|string|max:255',
            'nama_panggilan' => 'nullable|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before_or_equal:today',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string',
        ]);

        CalonSiswa::create($validated);

        return redirect()->route('calon-siswa.index')
            ->with('success', 'Data calon siswa berhasil ditambahkan.');
    }

    public function edit(CalonSiswa $calon_siswa)
    {
        $orangTua = OrangTua::orderBy('nama_ayah')->get();

        return view('calon_siswa.edit', compact(
            'calon_siswa',
            'orangTua'
        ));
    }

    public function update(Request $request, CalonSiswa $calon_siswa)
    {
        $validated = $request->validate([
            'orang_tua_id' => 'required|exists:orang_tua,id',
            'nama_lengkap' => 'required|string|max:255',
            'nama_panggilan' => 'nullable|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before_or_equal:today',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string',
        ]);

        $calon_siswa->update($validated);

        return redirect()->route('calon-siswa.index')
            ->with('success', 'Data calon siswa berhasil diperbarui.');
    }

    public function destroy(CalonSiswa $calon_siswa)
    {
        if ($calon_siswa->pendaftaran()->exists()) {
            return back()->with(
                'error',
                'Data tidak dapat dihapus karena masih terhubung dengan pendaftaran.'
            );
        }

        $calon_siswa->delete();

        return redirect()->route('calon-siswa.index')
            ->with('success', 'Data calon siswa berhasil dihapus.');
    }
}