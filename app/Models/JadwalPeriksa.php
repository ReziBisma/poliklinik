<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class JadwalPeriksa extends Model
{
    protected $table = 'jadwal_periksa';

    protected $fillable = [
        'id_dokter',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'status', 
    ];

    public function dokter()
    {
        return $this->belongsTo(User::class, 'id_dokter');
    }

    public function daftarPolis()
    {
        return $this->hasMany(DaftarPoli::class, 'id_jadwal');
    }

    public const ISO_HARI = [
        'Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4,
        'Jumat' => 5, 'Sabtu' => 6, 'Minggu' => 7,
    ];

    /**
     * Tanggal terdekat yang harinya sesuai jadwal ini.
     * Jika jadwal jatuh hari ini tetapi jam selesainya sudah lewat, pakai pekan depan.
     */
    public function tanggalBerikutnya(?Carbon $dari = null): Carbon
    {
        $sekarang = $dari ?? now();
        $tanggal  = $sekarang->copy()->startOfDay();
        $selisih  = (self::ISO_HARI[$this->hari] - $tanggal->dayOfWeekIso + 7) % 7;

        $tanggal->addDays($selisih);

        if ($selisih === 0 && $sekarang->format('H:i:s') >= $this->jam_selesai) {
            $tanggal->addWeek();
        }

        return $tanggal;
    }
}