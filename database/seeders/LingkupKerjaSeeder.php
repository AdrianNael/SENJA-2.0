<?php

namespace Database\Seeders;

use App\Models\LingkupKerja;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LingkupKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LingkupKerja::truncate();
        DB::table('lingkup_kerjas')->insert([
            ['parent_id'=>null, 'nama'=> 'Nasional'],
            ['parent_id'=>null, 'nama'=> 'Internasional'],
            // ['parent_id'=>null, 'nama'=> 'Penelitian dan Publikasi Bersama'],
            // ['parent_id'=>null, 'nama'=> 'PKM'],
            // ['parent_id'=>null, 'nama'=> 'Beasiswa'],
            // ['parent_id'=>null, 'nama'=> 'MBKM'],
        ]);
    }
}
