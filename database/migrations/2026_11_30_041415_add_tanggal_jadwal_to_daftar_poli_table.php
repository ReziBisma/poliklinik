<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daftar_poli', function (Blueprint $table) {
            $table->date('tanggal_jadwal')->nullable()->after('id_jadwal');
        });

        // Isi data lama: tanggal terdekat (sejak tanggal daftar) yang harinya cocok
        $iso = ['Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4,
                'Jumat' => 5, 'Sabtu' => 6, 'Minggu' => 7];

        $rows = DB::table('daftar_poli')
            ->join('jadwal_periksa', 'jadwal_periksa.id', '=', 'daftar_poli.id_jadwal')
            ->select('daftar_poli.id', 'daftar_poli.created_at', 'jadwal_periksa.hari')
            ->get();

        foreach ($rows as $row) {
            $dibuat  = Carbon::parse($row->created_at)->startOfDay();
            $selisih = ($iso[$row->hari] - $dibuat->dayOfWeekIso + 7) % 7;

            DB::table('daftar_poli')
                ->where('id', $row->id)
                ->update(['tanggal_jadwal' => $dibuat->addDays($selisih)->toDateString()]);
        }
    }

    public function down(): void
    {
        Schema::table('daftar_poli', function (Blueprint $table) {
            $table->dropColumn('tanggal_jadwal');
        });
    }
};