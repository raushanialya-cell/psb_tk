<?php

namespace App\Http\Controllers;

use App\Models\OrangTua;
use App\Models\CalonSiswa;
use App\Models\Periode;
use App\Models\Pendaftaran;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrangTua = OrangTua::count();

        $totalCalonSiswa = CalonSiswa::count();

        $totalPendaftar = Pendaftaran::count();

        $menunggu = Pendaftaran::where(
            'status', 'Menunggu'
        )->count();

        $terverifikasi = Pendaftaran::where(
            'status', 'Terverifikasi'
        )->count();

        $diterima = Pendaftaran::where(
            'status', 'Diterima'
        )->count();

        $ditolak = Pendaftaran::where(
            'status', 'Tidak Diterima'
        )->count();

        $periodeAktif = Periode::where(
            'status', 'Aktif'
        )->latest()->first();

        $pendaftaranTerbaru = Pendaftaran::with([
            'calonSiswa',
            'periode'
        ])->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalOrangTua',
            'totalCalonSiswa',
            'totalPendaftar',
            'menunggu',
            'terverifikasi',
            'diterima',
            'ditolak',
            'periodeAktif',
            'pendaftaranTerbaru'
        ));
    }
}