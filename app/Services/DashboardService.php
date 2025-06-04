<?php

namespace App\Services;

use App\Models\Kerjasama;
use App\Models\KerjasamasHasMitra;
use App\Models\LingkupKerja;
use App\Models\Mitra;

class DashboardService
{
    public function totalDocPerYear() {
        $container = array();

        for ($year = 2016; $year <= now()->year; $year++) {
            $container["$year"] = Kerjasama::selectRaw("count('id') as count")
                ->whereYear("tgl_mulai",$year)
                ->value("count");
        }
        return $container;
    }

    public function totalDocLingkup($id) {
        $container = Kerjasama::where('lingkup_kerja_id', $id)->count();

        return $container;
    }

    public function totalDocMitraLingkupBased($jenisMitra, $lingkup) {
        $container = array();

        foreach ($jenisMitra as $value) {
            $kelompok_mitra = Mitra::where("jenis_mitra_id", $value->id)->pluck("id");

            $container[$value->nama] = KerjasamasHasMitra::selectRaw("count('id') as count")
            ->whereIn('mitra_id', $kelompok_mitra)
            ->whereIn('kerjasama_id', Kerjasama::where('lingkup_kerja_id', $lingkup)->pluck('id'))
            ->value("count");
        }

        return $container;
    }
}
