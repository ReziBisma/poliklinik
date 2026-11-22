<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatPoliController extends Controller
{
    public function index()
    {
        $riwayat = DaftarPoli::with(['jadwalPeriksa.dokter.poli', 'periksa'])
            ->where('id_pasien', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pasien.riwayat.index', compact('riwayat'));
    }

    public function show($id)
    {
        $daftar = DaftarPoli::with([
                'jadwalPeriksa.dokter.poli',
                'periksa.detailPeriksas.obat',
            ])
            ->where('id_pasien', Auth::id())   // pasien hanya boleh lihat miliknya
            ->findOrFail($id);

        // Detail hanya boleh dibuka jika sudah diperiksa
        abort_if(!$daftar->periksa, 404);

        return view('pasien.riwayat.show', compact('daftar'));
    }
}