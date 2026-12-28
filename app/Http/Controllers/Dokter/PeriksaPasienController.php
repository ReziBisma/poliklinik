<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PeriksaPasienController extends Controller
{
    private const BIAYA_JASA = 150000;

    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        // Hanya boleh membuka pendaftaran milik dokter yang login
        DaftarPoli::whereHas('jadwalPeriksa', function ($q) {
            $q->where('id_dokter', Auth::id());
        })->findOrFail($id);

        $obats = Obat::orderBy('nama_obat')->get();

        return view('dokter.periksa-pasien.create', compact('obats', 'id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_daftar_poli' => 'required|exists:daftar_poli,id',
            'obat_json'      => 'required',
            'catatan'        => 'nullable|string',
        ], [
            'obat_json.required' => 'Pilih minimal satu obat.',
        ]);

        $decoded = json_decode($request->obat_json, true);
        $obatIds = is_array($decoded)
            ? array_values(array_unique(array_map('intval', $decoded)))
            : [];

        if (empty($obatIds)) {
            return back()->withInput()->with('error', 'Pilih minimal satu obat.');
        }

        try {
            DB::transaction(function () use ($request, $obatIds) {

                // 1. Kunci baris pendaftaran: mencegah pemeriksaan ganda untuk pendaftaran yang sama
                $daftar = DaftarPoli::with('jadwalPeriksa')
                    ->whereKey($request->id_daftar_poli)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ((int) $daftar->jadwalPeriksa->id_dokter !== (int) Auth::id()) {
                    throw new RuntimeException('Pendaftaran ini bukan milik pasien Anda.');
                }

                if (Periksa::where('id_daftar_poli', $daftar->id)->exists()) {
                    throw new RuntimeException('Pasien ini sudah diperiksa.');
                }

                // 2. Kunci baris obat. Diurutkan berdasarkan id supaya urutan penguncian
                //    selalu sama di semua transaksi (mencegah deadlock).
                $obats = Obat::whereIn('id', $obatIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                if ($obats->count() !== count($obatIds)) {
                    throw new RuntimeException('Ada obat yang tidak ditemukan.');
                }

                // 3. Periksa stok SETELAH baris terkunci (data pasti terbaru)
                foreach ($obats as $obat) {
                    if ($obat->stok < 1) {
                        throw new RuntimeException(
                            "Stok obat {$obat->nama_obat} habis. Pilih obat lain atau hapus dari resep."
                        );
                    }
                }

                // 4. Simpan pemeriksaan dengan biaya dihitung ulang dari database
                $periksa = Periksa::create([
                    'id_daftar_poli' => $daftar->id,
                    'tgl_periksa'    => now(),
                    'catatan'        => $request->catatan,
                    'biaya_periksa'  => self::BIAYA_JASA + $obats->sum('harga'),
                ]);

                // 5. Simpan resep dan kurangi stok
                foreach ($obats as $obat) {
                    DetailPeriksa::create([
                        'id_periksa' => $periksa->id,
                        'id_obat'    => $obat->id,
                    ]);

                    $obat->decrement('stok');
                }
            });
        } catch (RuntimeException $e) {
            // Transaksi otomatis dibatalkan (rollback): tidak ada data setengah jadi
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('periksa-pasien.index')
            ->with('success', 'Data periksa berhasil disimpan.');
    }
}