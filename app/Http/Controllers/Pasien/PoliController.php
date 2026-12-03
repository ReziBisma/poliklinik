<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PoliController extends Controller
{
    public function get()
    {
        $user  = Auth::user();
        $polis = Poli::orderBy('nama_poli')->get();

        // Urutkan berdasarkan hari (Senin -> Minggu), lalu jam mulai
        $jadwal = JadwalPeriksa::with('dokter.poli')
            ->get()
            ->sort(function ($a, $b) {
                return [JadwalPeriksa::ISO_HARI[$a->hari] ?? 99, $a->jam_mulai]
                   <=> [JadwalPeriksa::ISO_HARI[$b->hari] ?? 99, $b->jam_mulai];
            })
            ->values();

        return view('pasien.daftar', [
            'user'    => $user,
            'polis'   => $polis,
            'jadwals' => $jadwal,
        ]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'id_poli'   => 'required|exists:poli,id',
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'keluhan'   => 'required|string',
        ], [
            'id_poli.required'   => 'Poli wajib dipilih.',
            'id_jadwal.required' => 'Jadwal periksa wajib dipilih.',
            'keluhan.required'   => 'Keluhan wajib diisi.',
        ]);

        $pasienId = Auth::id();
        $jadwal   = JadwalPeriksa::with('dokter')->findOrFail($request->id_jadwal);

        // Jadwal yang dipilih harus milik poli yang dipilih
        if ((int) optional($jadwal->dokter)->id_poli !== (int) $request->id_poli) {
            return back()
                ->withInput()
                ->withErrors(['id_jadwal' => 'Jadwal yang dipilih tidak sesuai dengan poli.']);
        }

        // Tanggal nyata jadwal ini (hari cocok, terdekat dari hari ini)
        $tanggal = $jadwal->tanggalBerikutnya();

        // Cek pendaftaran ganda: tanggal jadwal sama + jam bertabrakan
        $sudahDaftar = DaftarPoli::where('id_pasien', $pasienId)
            ->whereDate('tanggal_jadwal', $tanggal)
            ->whereHas('jadwalPeriksa', function ($q) use ($jadwal) {
                $q->where('jam_mulai', '<', $jadwal->jam_selesai)
                  ->where('jam_selesai', '>', $jadwal->jam_mulai);
            })
            ->exists();

        if ($sudahDaftar) {
            return back()
                ->withInput()
                ->with('warning', 'Anda sudah mendaftar pada jadwal hari '
                    . $jadwal->hari . ', ' . $tanggal->format('d/m/Y')
                    . ' pukul ' . substr($jadwal->jam_mulai, 0, 5)
                    . ' - ' . substr($jadwal->jam_selesai, 0, 5)
                    . '. Silakan pilih jadwal lain.');
        }

        DB::transaction(function () use ($request, $pasienId, $tanggal) {
            // Nomor antrian dihitung per jadwal per tanggal jadwal
            $jumlah = DaftarPoli::where('id_jadwal', $request->id_jadwal)
                ->whereDate('tanggal_jadwal', $tanggal)
                ->count();

            DaftarPoli::create([
                'id_pasien'      => $pasienId,
                'id_jadwal'      => $request->id_jadwal,
                'tanggal_jadwal' => $tanggal->toDateString(),
                'keluhan'        => $request->keluhan,
                'no_antrian'     => $jumlah + 1,
            ]);
        });

        return redirect()
            ->route('pasien.daftar')
            ->with('message', 'Berhasil mendaftar ke poli untuk ' . $jadwal->hari
                . ', ' . $tanggal->format('d/m/Y'))
            ->with('type', 'success');
    }
}